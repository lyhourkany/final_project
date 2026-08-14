<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayWayService
{
    /**
     * Get the PayWay Purchase API URL.
     *
     * @return string
     */
    public function getApiUrl(): string
    {
        return config('payway.api_url');
    }

    /**
     * Get the PayWay Check Transaction API URL.
     *
     * @return string
     */
    public function getCheckUrl(): string
    {
        return config('payway.check_url');
    }

    /**
     * Generate the hash for PayWay security.
     *
     * @param string $str
     * @return string
     */
    public function getHash(string $str): string
    {
        $publicKey = config('payway.api_key');
        return base64_encode(hash_hmac('sha512', $str, $publicKey, true));
    }

    /**
     * ABA verification helper: Check transaction status with PayWay API
     *
     * @param string $tranId
     * @return bool
     */
    public function checkAbaApproved(string $tranId): bool
    {
        $merchantId = config('payway.merchant_id');
        $publicKey  = config('payway.api_key');
        $reqTime    = time();

        $hash = base64_encode(hash_hmac(
            'sha512',
            $reqTime . $merchantId . $tranId,
            $publicKey,
            true
        ));

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'User-Agent'   => 'LibraryPayWay/1.0 (Laravel)',
            ])->post(
                $this->getCheckUrl(),
                [
                    'req_time'    => $reqTime,
                    'merchant_id' => $merchantId,
                    'tran_id'     => $tranId,
                    'hash'        => $hash,
                ]
            );

            if (!$response->successful()) {
                Log::warning('ABA PayWay check transaction request failed', [
                    'tran_id' => $tranId,
                    'body'    => $response->body(),
                ]);
                return false;
            }

            $data = $response->json()['data'] ?? null;
            if (!$data) {
                return false;
            }

            $paymentStatus = $data['payment_status'] ?? null;
            $status        = $data['status'] ?? null;

            return ($paymentStatus === 'APPROVED') || ($status === 'success');
        } catch (\Exception $e) {
            Log::error('ABA PayWay check transaction exception', [
                'tran_id' => $tranId,
                'error'   => $e->getMessage(),
            ]);
            return false;
        }
    }
}
