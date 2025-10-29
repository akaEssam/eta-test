<?php

namespace App\Http\Controllers;

use App\Imports\ProductServiceImport;
use App\Models\Bill;
use App\Models\Branch;
use App\Models\Invoice;
use App\Models\ProductService;
use App\Models\ProductServiceCategory;
use App\Models\ProductServiceSubCategory;
use App\ProductServiceUnit;
use App\Tax;
use App\Vender;
use Illuminate\Http\Request;

class ProductServiceSubCategoryController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage constant category')) {

            $condition = [];

            if (Request()->has('category')) {
                $condition = [ 'category_id' => Request()->category];
            }

            $categories = ProductServiceSubCategory::with('getParentCategory')->where($condition)->get();

            return view('productServiceSubCategory.index', compact('categories'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function create()
    {
        if (\Auth::user()->can('manage constant category')) {

            $categories =  self::formatData(ProductServiceCategory::get());

            return view('productServiceSubCategory.create', compact('categories'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create constant category')) {

            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required|max:20',
                    'category_id' => 'required',
                    'color' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $category  = new ProductServiceSubCategory();
            $category->name  = $request->name;
            $category->color = $request->color;
             $category->category_id  = $request->category_id;
            $category->created_by = \Auth::user()->creatorId();
            $category->save();

            return redirect()->route('product-category-sub.index')->with('success', __('Category successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }


    public function edit($id)
    {

        if (\Auth::user()->can('edit constant category')) {
             $category = ProductServiceSubCategory::find($id);
             $categories =  self::formatData(ProductServiceCategory::get());
            return view('productServiceSubCategory.edit', compact('category', 'categories'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }


    public function update(Request $request, $id)
    {
        if (\Auth::user()->can('edit constant category')) {
            $category = ProductServiceSubCategory::find($id);
           // if ($category->created_by == \Auth::user()->creatorId()) {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'name' => 'required|max:20',
                        'color' => 'required',
                        'category_id' => 'required'
                    ]
                );
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }

                $category->name  = $request->name;
                $category->color = $request->color;
                $category->category_id  = $request->category_id;

                $category->save();

                return redirect()->route('product-category-sub.index')->with('success', __('Category successfully updated.'));
            // } else {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($id)
    {
        if (\Auth::user()->can('delete constant category')) {
            $category = ProductServiceSubCategory::find($id);
           // if ($category->created_by == \Auth::user()->creatorId()) {

                // if ($category->type == 0) {
                //     $categories = ProductService::where('category_id', $category->id)->first();
                // }

                if (!empty($categories)) {
                    return redirect()->back()->with('error', __('this category is already assign so please move or remove this category related data.'));
                }

                $category->delete();

                return redirect()->route('product-category-sub.index')->with('success', __('Category successfully deleted.'));
            // } else {
            //     return redirect()->back()->with('error', __('Permission denied.'));
            // }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function getProductCategories()
    {
        $cat = ProductServiceCategory::getallCategories();


        $all_products = ProductService::getallproducts()->count();
        //        dd($all_products);
        $html = '<div class="mb-3 mr-2 zoom-in ">
                  <div class="card rounded-10 card-stats mb-0 cat-active overflow-hidden" data-id="0">
                     <div class="category-select" data-cat-id="0">
                        <button type="button" class="btn tab-btns btn-primary">' . __("All Categories") . '</button>
                     </div>
                  </div>
               </div>';
        foreach ($cat as $key => $c) {
            $dcls = 'category-select';
            //            if($c->products > 0){
            //                $dcls = 'category-select';
            //            }
            $html .= ' <div class="mb-3 mr-2 zoom-in cat-list-btn">
                          <div class="card rounded-10 card-stats mb-0 overflow-hidden " data-id="' . $c->id . '">
                             <div class="' . $dcls . '" data-cat-id="' . $c->id . '">
                                <button type="button" class="btn tab-btns btn-primary">' . $c->name . '</button>
                             </div>
                          </div>
                       </div>';
        }
        //dd($html);
        return Response($html);
    }

    private static function formatData($data)
    {
        $temp = [];
        foreach ($data as $key => $value) {
            $temp[$value->id] = $value->name;
        }
        return $temp;
    }

    public function getSubCategoryByCategory(Request $request)
    {
        $category = ProductServiceSubCategory::where('category_id', $request->category_id)->get();
        $FormatedCategory = count($this->formatData($category))?$this->formatData($category):[];
        return response()->json(['data' => $FormatedCategory]);
    }

    public static function getSubCategory()
    {
        $category = ProductServiceSubCategory::get();
         return  count(self::formatData($category))?self::formatData($category):[];
     }


}
