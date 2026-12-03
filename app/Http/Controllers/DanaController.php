<?php

namespace App\Http\Controllers;

use App\Services\DanaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DanaController extends Controller
{
    protected DanaService $danaService;

    public function __construct(DanaService $danaService)
    {
        $this->danaService = $danaService;
    }

    /**
     * Membuat pembayaran QRIS DANA.
     */
    public function paymentPage(Request $request): JsonResponse
    {
        $request->validate([
            'amount' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        try {

            $amount =
                $request->integer('amount');

            /*
            |--------------------------------------------------------------------------
            | Maksimal 64 karakter.
            |--------------------------------------------------------------------------
            */

            $partnerReferenceNo =
                'QR' .
                now('Asia/Jakarta')->format('ymdHis') .
                Str::upper(Str::random(5));

            /*
            |--------------------------------------------------------------------------
            | CREATE QRIS ORDER
            |--------------------------------------------------------------------------
            */

            $result =
                $this->danaService->createPaymentPage(
                    amount: $amount,
                    partnerReferenceNo: $partnerReferenceNo
                );

            /*
            |--------------------------------------------------------------------------
            | SIMPAN KE SESSION
            |--------------------------------------------------------------------------
            */

            session([
                'dana_payment' => [

                    'amount' =>
                        $amount,

                    'reference_no' =>
                        $result['reference_no']
                        ?? null,

                    'partner_reference_no' =>
                        $result['partner_reference_no']
                        ?? $partnerReferenceNo,

                    'payment_code' =>
                        $result['payment_code']
                        ?? null,

                    'redirect_url' =>
                        $result['redirect_url']
                        ?? null,

                    'expired_at' =>
                        $result['expired_at']
                        ?? null,

                    'created_at' =>
                        now('Asia/Jakarta')
                            ->toDateTimeString(),
                ],
            ]);

            Log::info(
                'DANA QRIS PAYMENT SESSION SAVED',
                [
                    'amount' =>
                        $amount,

                    'reference_no' =>
                        $result['reference_no']
                        ?? null,

                    'partner_reference_no' =>
                        $result['partner_reference_no']
                        ?? $partnerReferenceNo,

                    'payment_code' =>
                        $result['payment_code']
                        ?? null,

                    'redirect_url' =>
                        $result['redirect_url']
                        ?? null,

                    'expired_at' =>
                        $result['expired_at']
                        ?? null,
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | JANGAN REDIRECT KE webRedirectUrl
            |--------------------------------------------------------------------------
            |
            | Kita tampilkan QRIS pada halaman payment-return
            | milik website sendiri.
            |
            */

            return response()->json([

                'success' =>
                    true,

                'reference_no' =>
                    $result['reference_no']
                    ?? null,

                'partner_reference_no' =>
                    $result['partner_reference_no']
                    ?? $partnerReferenceNo,

                'payment_code' =>
                    $result['payment_code']
                    ?? null,

                'expired_at' =>
                    $result['expired_at']
                    ?? null,

                /*
                |--------------------------------------------------------------------------
                | URL HALAMAN QRIS KITA
                |--------------------------------------------------------------------------
                */

                'payment_return_url' =>
                    route('qris.return'),
            ]);

        } catch (\Throwable $e) {

            Log::error(
                'DANA QRIS PAYMENT PAGE ERROR',
                [
                    'message' =>
                        $e->getMessage(),

                    'class' =>
                        get_class($e),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),
                ]
            );

            return response()->json([
                'success' =>
                    false,

                'message' =>
                    $e->getMessage(),

                'error_class' =>
                    get_class($e),
            ], 500);
        }
    }

    /**
     * Cek status pembayaran DANA.
     */
    public function status(Request $request): JsonResponse
    {
        $request->validate([
            'partner_reference_no' => [
                'required',
                'string',
            ],
        ]);

        try {

            $result =
                $this->danaService->queryPayment(
                    $request
                        ->string('partner_reference_no')
                        ->toString()
                );

            return response()->json([

                'success' =>
                    true,

                'status' =>
                    $result['status']
                    ?? null,

                'reference_no' =>
                    $result['reference_no']
                    ?? null,

                'partner_reference_no' =>
                    $result['partner_reference_no']
                    ?? null,

                'response_code' =>
                    $result['response_code']
                    ?? null,

                'response_message' =>
                    $result['response_message']
                    ?? null,
            ]);

        } catch (\Throwable $e) {

            Log::error(
                'DANA STATUS ERROR',
                [
                    'message' =>
                        $e->getMessage(),

                    'class' =>
                        get_class($e),

                    'partner_reference_no' =>
                        $request->input(
                            'partner_reference_no'
                        ),
                ]
            );

            return response()->json([
                'success' =>
                    false,

                'message' =>
                    $e->getMessage(),

                'error_class' =>
                    get_class($e),
            ], 500);
        }
    }

    /**
     * Halaman QRIS merchant.
     */
    public function paymentReturn(Request $request)
    {
        $payment =
            session(
                'dana_payment',
                []
            );

        /*
        |--------------------------------------------------------------------------
        | Ambil dari URL jika DANA melakukan redirect
        |--------------------------------------------------------------------------
        */

        $partnerReferenceNo =
            $request->query(
                'partnerReferenceNo'
            )
            ??
            $request->query(
                'partner_reference_no'
            )
            ??
            ($payment[
                'partner_reference_no'
            ] ?? null);

        $referenceNo =
            $request->query(
                'referenceNo'
            )
            ??
            $request->query(
                'reference_no'
            )
            ??
            ($payment[
                'reference_no'
            ] ?? null);

        /*
        |--------------------------------------------------------------------------
        | Ambil data pembayaran dari session
        |--------------------------------------------------------------------------
        */

        $amount =
            $payment['amount']
            ?? null;

        $paymentCode =
            $payment['payment_code']
            ?? null;

        $expiredAt =
            $payment['expired_at']
            ?? null;

        $status = null;

        /*
        |--------------------------------------------------------------------------
        | Jika DANA redirect kembali setelah pembayaran,
        | cek status terbaru.
        |--------------------------------------------------------------------------
        */

        if ($partnerReferenceNo) {

            try {

                $result =
                    $this->danaService
                        ->queryPayment(
                            $partnerReferenceNo
                        );

                $status =
                    $result['status']
                    ?? null;

                if (!$referenceNo) {

                    $referenceNo =
                        $result['reference_no']
                        ?? null;
                }

            } catch (\Throwable $e) {

                Log::warning(
                    'DANA RETURN STATUS CHECK FAILED',
                    [
                        'message' =>
                            $e->getMessage(),

                        'partner_reference_no' =>
                            $partnerReferenceNo,
                    ]
                );
            }
        }

        return view(
            'kasir.payment-return',
            [
                'amount' =>
                    $amount,

                'paymentCode' =>
                    $paymentCode,

                'partnerReferenceNo' =>
                    $partnerReferenceNo,

                'referenceNo' =>
                    $referenceNo,

                'expiredAt' =>
                    $expiredAt,

                'status' =>
                    $status,
            ]
        );
    }
}