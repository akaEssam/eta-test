<?php

namespace App\Jobs;

use App\Http\Controllers\EG_Invoice\InvoicesController as EG_InvoiceInvoicesController;
use App\Http\Controllers\InvoicesController;
use App\Models\SystemInvoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendInvoiceToETAJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $invoiceId;
    protected $token;
    protected $table;

    /**
     * Create a new job instance.
     */
    public function __construct($invoiceId, $token, $table)
    {
        $this->invoiceId = $invoiceId;
        $this->token = $token;
        $this->table = $table;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $invoice = SystemInvoice::findOrFail($this->invoiceId);

            $controller = app(\App\Http\Controllers\InvoicesSystemController::class);
            $token = $this->token;

            if (!$token['data']) {
                Log::error("E_INVOICE: Token failed for invoice #{$this->invoiceId}");
                return;
            }

            $baseUrl = env('INVOICES_SYSTEMS_URL');
            $invoicesUrl = "{$baseUrl}/v1/subscription/invoice/{$invoice->system_id}/";
            $response = Http::withToken($token['data'])->get($invoicesUrl)->object();
            $data = (array) $response;
            $eGInvoice = new EG_InvoiceInvoicesController($this->table);
            $op = $eGInvoice->sendFixedItemInvoice($data);

            if ($op['status'] == true && isset($op['data']['submissionId'])) {
                $invoice->update([
                    'submission_id' => $op['data']['submissionId'],
                    'internal_id' => $op['data']['acceptedDocuments'][0]['internalId'] ?? null,
                    'submission_data' => json_encode($op['data'])
                ]);

                Log::info("E_INVOICE: Invoice #{$this->invoiceId} sent successfully (Submission ID: {$op['data']['submissionId']})");
            } else {
                Log::error("E_INVOICE: Error sending invoice #{$this->invoiceId} - " . json_encode($op['data']));
            }
        } catch (\Throwable $t) {
            Log::error("E_INVOICE: Failed for invoice #{$this->invoiceId} - " . $t->getMessage());
        }
    }
}
