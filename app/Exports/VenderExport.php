<?php

namespace App\Exports;

use App\Models\Vender;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VenderExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $venders = new Vender;
        // if (applyBranch()) {
        //     $data = $venders->where('branch_id', applyBranch())->paginate(15);
        // } else {
        $data = $venders->select('vender_id', 'name', 'billing_address', 'tax_number', 'file_number', 'tax_office', 'contact')->get();
        // }

        foreach ($data as $k => $vendor) {
            // unset(
            //     $vendor->password,
            //     $vendor->lang,
            //     $vendor->created_by,
            //     $vendor->email_verified_at,
            //     $vendor->remember_token,
            //     $vendor->email,
            //     $vendor->id,

            // );

            $data[$k]["vender_id"]        = $vendor->vender_id;
            $data[$k]["name"]        = $vendor->name;
            $data[$k]["billing_address"]        = $vendor->billing_address;
            $data[$k]["tax_number"]        = $vendor->tax_number;
            $data[$k]["file_number"]        = $vendor->file_number;
            $data[$k]["tax_office"]        = $vendor->tax_office;
            $data[$k]["contact"]        = $vendor->contact;
            // $data[$k]["balance"]          = \Auth::user()->priceFormat($vendor->balance);
            //            $data[$k]["location"]         = Vender::$country_array[$vendor->location];
            //            $data[$k]["company_location"] = Vender::$country_array[$vendor->company_location];
            // $data[$k]["avatar"]           = !empty($vendor->avatar) ? asset(\Storage::url('uploads/avatar')) . '/' . $vendor->avatar : '-';
            //            $data[$k]["trade_license"]    = !empty($vendor->trade_license) ? asset(\Storage::url('uploads/product')) . '/' . $vendor->trade_license : '-';
            //            $data[$k]["vat_license"]      = !empty($vendor->vat_license) ? asset(\Storage::url('uploads/product')) . '/' . $vendor->vat_license : '-';
            //            $data[$k]["catalog"]          = !empty($vendor->catalog) ? asset(\Storage::url('uploads/product')) . '/' . $vendor->catalog : '-';
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            // "ID",
            "م",
            "الاسم",
            "العنوان",
            "رقم التسجيل",
            "رقم الملف",
            "مأمورية",
            "التليفون",
            // "Billing State",
            // "Billing City",
            // "Billing Phone",
            // "Billing Zip",
            // "Billing Address",
            // "Shipping Name",
            // "Shipping Country",
            // "Shipping State",
            // "Shipping City",
            // "Shipping Phone",
            // "Shipping Zip",
            // "Shipping Address",
            // "Lang",
            // "Balance",
            // "Created At",
            // "Updated At",
        ];
    }
}
