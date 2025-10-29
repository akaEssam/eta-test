<?php

namespace App\Http\Controllers\EG_Invoice;

use App\Http\Controllers\Controller;
use App\Http\Controllers\EG_Invoice\Upload as EG_InvoiceUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function getSettings()
    {
        $dbName = 'invoice_settings';
        if (request()->filled('main_type') && request()->query('main_type') == 2) {
            $dbName = 'invoice_settings_two';
        }

        $settings = DB::table($dbName)->get();
        return view('eg_invoice.settings.settings', ['data' => $settings]);
    }

    public function update(Request $request)
    {
        $data = $request->all();

        $dbName = 'invoice_settings';
        if (request()->filled('main_type') && request()->query('main_type') == 2) {
            $dbName = 'invoice_settings_two';
        }

        if ($request->has('logo')) {
            $settings = DB::table($dbName)->get();
            $data['logo'] = EG_InvoiceUpload::upload([
                'file'        => 'logo',
                'path'        => 'Logos',
                'upload_type' => 'single',
                'delete_file' => '',
            ]);
        }

        foreach ($data as $key => $val) {
            if ($key == '_token') {
                continue;
            }

            $update = DB::table($dbName)->where('key', $key)->update(['value' => $val]);
        }

        session()->flash('success', __('updatedDone'));

        return redirect(route('egInvoice.settings', ['main_type' => request()->query('main_type', 1)]));
    }
}
