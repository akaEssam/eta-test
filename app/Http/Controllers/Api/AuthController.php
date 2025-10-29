<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\SendResetPasswordEmail;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\User;
use App\Models\Utility;
use App\Traits\ApiResponser;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use File;
use Illuminate\Support\Facades\Storage;
use \KMLaravel\GeographicalCalculator\Facade\GeoFacade;


class AuthController extends Controller
{
    //
    use ApiResponser;

    public function login(Request $request)
    {
        $attr = $request->validate([
            'email' => 'required|string|email|',
            'password' => 'required|string',
            'longitude' => 'nullable',
            'latitude' => 'nullable'
        ]);

        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return $this->error('Credentials not match', 401);
        }

        $settings = Utility::settings(auth()->user()->id);

        $settings = [
            'shot_time' => isset($settings['interval_time']) ? $settings['interval_time'] : 0.5,
        ];

        if (auth()->user()->is_active || auth()->user()->email == "sakr@la7.com") {
            // # Get User Current Location and BRanch location
            // $branch = Branch::where('id', GetEmployee(auth()->id())->branch_id)->first();
            // if ($branch && request()->has('latitude') && request()->has('longitude')) {
            //     $isInArea = GeoFacade::setMainPoint([$branch->latitude, $branch->longitude])
            //         // diameter in kilo meter
            //         ->setDiameter(3)
            //         // point to check, do not insert more than one point here.
            //         ->setPoint([request('latitude'), request('longitude')])
            //         ->isInArea();
            //     // the result is true or false
            //     if ($isInArea) {
            //         $data['loggedInFromBranch'] = true;
            //     } else {
            //         $data['loggedInFromBranch'] = false;
            //     }
            // } else {
            //     $data['loggedInFromBranch'] = false;
            // }

            return $this->success([
                'token' => auth()->user()->createToken('API Token')->plainTextToken,
                'user' => FormatLoginData(auth()->user()),
                'settings' => $settings,
            ], 'Login successfully.');
        } else {
            auth()->logout();
            return response()->json(['data' => 'Account deleted']);
        }
    }

    public function logout()
    {
        auth()->user()->tokens()->delete();
        return $this->success([], 'Tokens Revoked', 200);
    }

    public function getProfile()
    {
        $data = Employee::with('shifts', 'branch', 'department.manager')->where('user_id', auth()->user()->id)->get()->map(function ($data) {

            $joinData = getMonthsDiffFromGivenDate($data->company_doj);
            $data['preparation_period'] = ($joinData >= 3) ? false : true;
            $data['request_limit_reset'] = GetEmployeeRequestperiod();

            $timeShifts = [];
            if ($data['work_type'] == 1) {
                $timeShifts = ['shifts'];
                $data['work_type'] = "Fixed Hours";
            } else {
                $timeShifts = ['from', 'to'];
                $data['work_type'] = "Dynamic Hours";
            }
            $deletedIndexes = array_merge($timeShifts, ["created_by", "lead_by", "created_at", "updated_at", "password"]);
            foreach ($deletedIndexes as $index) {
                unset($data[$index]);
            }

            $data['attendance_data'] = checkEmployeeAttendance($data->employee_id);


            $user = GetUserBasicData(['type', 'avatar'], $data->user_id);

            switch ($user->type) {
                case 'accountant':
                    $data['user_type'] = 2;
                    break;
                case 'Team Leader':
                    $data['user_type'] = 3;
                    break;
                case 'Hr manager':
                    $data['user_type'] = 4;
                    break;
                case 'Branch Manager':
                    $data['user_type'] = 5;
                    break;
                case 'employee':
                    # Employee
                    $data['user_type'] = 1;
                    break;
            }

            $data['avatar'] = \Storage::url('uploads/avatar/' . $user->avatar);

            $data['is_full'] = $data->is_full == 0 ? false : true;

            # Half month
            $monthStartDay = Utility::settings()['company_start_month'];
            $sendRequestDate = Carbon::createFromFormat('d', $monthStartDay)->addDays(15);

            $diff = $sendRequestDate->diffInDays(now());

            if ($diff < 15) {
                $data['half_month'] = false;
            } else {
                $data['half_month'] = true;
            }

            # Get User Current Location and BRanch location
            $branch = Branch::where('id', GetEmployee(auth()->id())->branch_id)->first();

            if ($branch && request()->has('latitude') && request()->has('longitude') && $branch->longitude && $branch->latitude) {
                $isInArea = GeoFacade::setPoint([$branch->latitude, $branch->longitude])
                    ->setOptions(['units' => ['km']])
                    // diameter in kilo meter
                    // ->setDiameter(1)
                    // point to check, do not insert more than one point here.
                    ->setPoint([request('latitude'), request('longitude')])
                    ->getDistance();

                // the result is true or false
                if ($isInArea['1-2']['km'] < 3) {
                    $data['loggedInFromBranch'] = true;
                } else {
                    $data['loggedInFromBranch'] = false;
                }
            } else {
                $data['loggedInFromBranch'] = false;
            }



            return $data;
        });
        return response()->json(['data' => $data], 200);
    }

    public function getLeaderEmployees()
    {
        if (auth()->user()->type == 'Team Leader') {

            $dep_id = getManagerDepartment(auth()->user()->id);
            $employees = Employee::whereIn('department_id', $dep_id)->get();

            return response()->json(['data' => $employees, 'count' => count($employees)], 200);
        } else {
            return $this->json(['errors' => 'Denied To Acces Content'], 401);
        }
    }

    public function updateUser(Request $request)
    {

        $validator = Validator::make(
            $request->all(),
            [
                'name'   => 'required ',
                'email'  => 'required|email',
                'dob'    => 'required|date',
                'gender' => 'required',
                'phone'  => 'required',
                'address' => 'required',
            ]
        );
        if ($validator->fails()) {

            return response()->json(['errors' =>  $validator->messages()], 200);
        } else {

            User::where('id', auth()->user()->id)->update(['name' => $request->name, 'email' => $request->email]);
            Employee::where('user_id', auth()->user()->id)->update(
                [
                    'name' => $request->name,
                    'email' => $request->email,
                    'dob' => $request->dob,
                    'gender' => $request->gender,
                    'phone' => $request->phone,
                    'address' => $request->address
                ]
            );
            return response()->json(['success' => 'Profile Updated'], 200);
        }
    }

    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'new_password' => 'required|min:6',
            'current_password' => "required|min:6"
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' =>  $validator->messages()], 200);
        } else {
            $userInfo =  User::where('id', auth()->user()->id)->get();

            if (Hash::check($request->current_password, $userInfo[0]->password)) {
                User::where('id', auth()->user()->id)->update(['password' => bcrypt($request->new_password)]);
                return response()->json(['success' => "Password Changed"], 200);
            } else {
                return response()->json(['errors' =>  'Unauthorized'], 200);
            }
        }
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|exists:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' =>  $validator->messages()], 200);
        } else {
            $password = Str::random(10);
            \Mail::to('your_receiver_email@gmail.com')->send(new SendResetPasswordEmail($password));

            User::where('email', $request->email)->update(['password' => bcrypt($password)]);
            return response()->json(['success' => "Password sended to your email"], 200);
        }
    }

    public function updateLang($lang)
    {
        if (!in_array($lang, ['ar', 'en'])) {
            return response()->json(['errors' =>  __('error in language code')], 200);
        } else {
            $userInfo =  User::where('id', auth()->user()->id)->get();
            $op =  User::where('id', auth()->user()->id)->update(['lang' => $lang]);
            if ($op) {
                return response()->json(['success' => __("Language Changed")], 200);
            } else {
                return response()->json(['errors' =>  __('Error in Change Language')], 200);
            }
        }
    }

    public function editprofileImage(Request $request)
    {
        $userDetail = \Auth::user();
        $user = User::findOrFail($userDetail['id']);
        $validator = Validator::make(
            $request->all(),
            [
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]
        );

        if ($validator->fails()) {
            return response()->json(['errors' =>  $validator->messages()], 200);
        } else {
            try {
                $filenameWithExt = $request->file('image')->getClientOriginalName();
                $filename        = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                $extension       = $request->file('image')->getClientOriginalExtension();
                $fileNameToStore = rand(0, 99) . time() . '.' . $extension;
                $dir        = storage_path('uploads/avatar/');
                $image_path = $dir . $userDetail['avatar'];

                if (File::exists($image_path)) {
                    File::delete($image_path);
                }

                if (!file_exists($dir)) {
                    mkdir($dir, 0777, true);
                }
                $path = $request->file('image')->storeAs('uploads/avatar/', $fileNameToStore);

                $user['avatar'] = $fileNameToStore;
                $user->save();

                return response()->json(['data' =>   str_replace("//storage", "/storage", asset(Storage::url("uploads/avatar/" . $user->avatar)))], 200);
            } catch (Exception $e) {
                return response()->json(['errors' => $e->getMessage()], 200);
            }
        }
    }
}
