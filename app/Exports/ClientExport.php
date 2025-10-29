<?php

namespace App\Exports;

use App\Models\Client;
use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ClientExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $customer = Customer::query()->clients();
        if (applyBranch()) {
            $data = $customer->where('branch_id', applyBranch())->paginate(15);
        } else {
            $data = $customer->get();
        }

        foreach ($data as $k => $customer) {
            unset($customer->password, $customer->lang, $customer->created_by, $customer->email_verified_at, $customer->remember_token);
            $data[$k]["customer_id"] = \Auth::user()->customerNumberFormat($customer->customer_id);
            $data[$k]["balance"]     = \Auth::user()->priceFormat($customer->balance);
            $data[$k]["avatar"]      = !empty($customer->avatar) ? asset(\Storage::url('uploads/avatar')) . '/' . $customer->avatar : '-';
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            "ID",
            "Client No",
            "Name",
            "Email",
            "Contact",
            "Avatar",
            "Active Status",
            "Billing Name",
            "Billing Country",
            "Billing State",
            "Billing City",
            "Billing Phone",
            "Billing Zip",
            "Billing Address",
            "Shipping Name",
            "Shipping Country",
            "Shipping State",
            "Shipping City",
            "Shipping Phone",
            "Shipping Zip",
            "Shipping Address",
            "Balance",
            "created_at",
            "updated_at",
        ];
    }
}
