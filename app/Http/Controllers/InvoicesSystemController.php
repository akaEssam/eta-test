<?php

namespace App\Http\Controllers;

use App\Http\Controllers\EG_Invoice\InvoicesController;
use App\Jobs\SendInvoiceToETAJob;
use App\Models\SystemInvoice;
use AWS\CRT\Log;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log as FacadesLog;
use Illuminate\Support\Facades\Queue;
use Throwable;

class InvoicesSystemController extends Controller
{
    public function index()
    {
        try {
            $data = SystemInvoice::query();

            if (request()->filled('date_from')) {
                $data = $data->where('invoice_date', '>=', request()->query('date_from') . ' 00:00:00');
            }

            if (request()->filled('date_to')) {
                $data = $data->where('invoice_date', '<=', request()->query('date_to') . ' 23:59:59');
            }

            if (request()->filled('branch')) {
                $data = $data->where('branch_id', request()->query('branch'));
            }

            $data = $data->paginate(50)->appends(request()->query());

            $mainType = request()->query('main_type') ?? 2;

            return view('invoice-systems.index', [
                'data' => $data,
                'mainType' => $mainType
            ]);
        } catch (Throwable $t) {
            return redirect()->back()->with('error', $t->getMessage());
        }
    }

    public function show($id)
    {
        $response = SystemInvoice::query()->findOrFail($id);

        try {
            return view('invoice-systems.show', [
                'data' => $response,
            ]);
        } catch (Throwable $t) {
            return redirect()->back()->with('error', $t->getMessage());
        }
    }

    public function showBranchInvoices($branchId)
    {
        try {
            $data = SystemInvoice::query()->where('branch_id', $branchId);

            if (request()->filled('date_from')) {
                $data = $data->where('invoice_date', '>=', request()->query('date_from') . ' 00:00:00');
            }

            if (request()->filled('date_to')) {
                $data = $data->where('invoice_date', '<=', request()->query('date_to') . ' 23:59:59');
            }

            $data = $data->paginate(50)->appends(request()->query());

            return view('invoice-systems.branch-invoices', [
                'data' => $data,
                'branchId' => $branchId
            ]);
        } catch (Throwable $t) {
            return redirect()->back()->with('error', $t->getMessage());
        }
    }

    public function showBranchInvoice($id, $branchId)
    {
        $response = SystemInvoice::query()->findOrFail($id);

        try {
            return view('invoice-systems.single-branch-invoice', [
                'data' => $response,
                'branchId' => $branchId
            ]);
        } catch (Throwable $t) {
            return redirect()->back()->with('error', $t->getMessage());
        }
    }


    public function sendBranchInvoice()
    {
        try {
            $id = request()->invoiceId;
            $invoice = SystemInvoice::findOrFail($id);

            if(Request()->has('main_type') && Request()->main_type == 2){
                $table = 'invoice_settings_two';
            }else{
                $table = 'invoice_settings';
            }

            $token = $this->getToken();
            if ($token['data']) {
                $baseUrl = env('INVOICES_SYSTEMS_URL');
                $invoicesUrl = "{$baseUrl}/v1/subscription/invoice/{$invoice->system_id}/";
                $response = Http::withToken($token['data'])->get($invoicesUrl)->object();
                $data = (array) $response;
                $eGInvoice = new InvoicesController($table);
                $op = $eGInvoice->sendFixedItemInvoice($data);

                if ($op['status'] == true && $op['data']['submissionId']) {
                    SystemInvoice::where('id', $id)->update([
                        'submission_id' => $op['data']['submissionId'],
                        'internal_id' => $op['data']['acceptedDocuments'][0]['internalId'] ?? null,
                        'submission_data' => json_encode($op['data'])
                    ]);

                    session()->flash('success', __('Invoice sent successfully & reference number is : ') . $op['data']['submissionId']);
                } else {
                    session()->flash('error', __('Something is wrong with the invoice.'));
                    FacadesLog::info('E_INVOICE: ' . json_encode($op['data']));
                }

                if (isset($response->id)) {
                    return  redirect()->back();
                } else {
                    return redirect()->back()->with('error', __('Something is wrong.'));
                }
            } else {
                return redirect()->back()->with('error', $token['message']);
            }
        } catch (Throwable $t) {
            return redirect()->back()->with('error', $t->getMessage());
        }
    }

    public function bulkSendToETA(Request $request)
    {
        try {

            if($request->has('main_type') && $request->main_type == 2){
                $table = 'invoice_settings_two';
            }else{
                $table = 'invoice_settings';
            }

            $invoiceIds = explode(',', $request->invoice_ids);

            if (empty($invoiceIds)) {
                return redirect()->back()->with('error', __('No invoices selected.'));
            }
            $token = $this->getToken();

            foreach ($invoiceIds as $id) {
                Queue::push(new SendInvoiceToETAJob($id ,$token , $table));
            }

            return redirect()->back()->with('success', __('Invoices are being sent to ETA in the background.'));
        } catch (\Throwable $t) {
            return redirect()->back()->with('error', $t->getMessage());
        }
    }

    public function confirm($id)
    {
        try {
            SystemInvoice::where('id', $id)->update(['status' => 1]);
            return redirect()->back()->with('success', __('updatedDone'));
        } catch (Throwable $t) {
            return redirect()->back()->withErrors($t->getMessage());
        }
    }

    private function getToken()
    {
        try {
            $mobile = env('INVOICES_SYSTEMS_MOBILE');
            $password = env('INVOICES_SYSTEMS_PASSWORD');
            $baseUrl = env('INVOICES_SYSTEMS_URL');
            // dd("{$baseUrl}/auth/login/");
            $response = Http::post("{$baseUrl}/auth/login/", [
                'mobile' => $mobile,
                'password' => $password
            ])->object();

            if (isset($response->access)) {
                return ['status' => true, 'data' => $response->access, 'message' => __('Logged in')];
            } else {
                return ['status' => false, 'data' => null, 'message' => __('Login failed')];
            }
        } catch (Throwable $t) {
            return ['status' => false, 'data' => null, 'message' => __('Login failed')];
        }
    }



    private function generatePaginationLinks($count)
    {
        $perPage = 50;     // Items per page
        $currentPage = request('page', 1); // Get current page from request, default to 1

        // Create an empty collection since we don't have actual data
        $emptyItems = new Collection();

        $paginator = new LengthAwarePaginator(
            $emptyItems,
            $count,
            $perPage,
            $currentPage,
            ['path' => request()->url()] // Set the base URL for pagination links
        );

        return $paginator;
    }
}
