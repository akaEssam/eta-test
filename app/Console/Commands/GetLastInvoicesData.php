<?php

namespace App\Console\Commands;

use App\Models\SystemInvoice;
use App\Models\Utility;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GetLastInvoicesData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoice:update-dp';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get Invoices from API and update db records';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Log::info('Fetch invoices');
        $token = $this->getToken();

        if ($token['data']) {
            $branches = Utility::getBranches();

            foreach ($branches as $branch) {

                $baseUrl = env('INVOICES_SYSTEMS_URL');
                $invoicesUrl = "{$baseUrl}/v1/subscription/invoice/";

                $params = ['limit' => 10000];
                $params['branch'] = $branch->id;
                $params['date_from'] = Carbon::now()->subDay()->format('Y-m-d');
                $params['date_to'] = Carbon::now()->format('Y-m-d');
                $response = Http::withToken($token['data'])->get($invoicesUrl, $params)->object();

                if (isset($response->results)) {
                    foreach ($response->results as $invoice) {
                        SystemInvoice::query()->firstOrCreate(['invoice_number' => $invoice->invoice_number], [
                            'system_id' => $invoice->id,
                            'invoice_number' => $invoice->invoice_number,
                            'invoice_date' => Carbon::parse($invoice->invoice_date)->format('Y-m-d H:i:s'),
                            'invoice_subtotal' => $invoice->invoice_subtotal,
                            'tax' => $invoice->tax,
                            'service' => $invoice->service,
                            'user_name' => $invoice->user_name,
                            'discount' => $invoice->discount,
                            'invoice_total' => $invoice->invoice_total,
                            'refunded_amount' => $invoice->refunded_amount,
                            'branch_id' => $branch->id
                        ]);
                    }
                }
            }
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
}
