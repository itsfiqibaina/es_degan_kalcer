<?php

namespace App\Services;

use Dana\Configuration;
use Dana\PaymentGateway\v1\Api\PaymentGatewayApi;
use Dana\PaymentGateway\v1\Model\CreateOrderByApiAdditionalInfo;
use Dana\PaymentGateway\v1\Model\CreateOrderRequest;
use Dana\PaymentGateway\v1\Model\EnvInfo;
use Dana\PaymentGateway\v1\Model\Money;
use Dana\PaymentGateway\v1\Model\OrderApiObject;
use Dana\PaymentGateway\v1\Model\PayOptionDetail;
use Dana\PaymentGateway\v1\Model\UrlParam;
use Dana\PaymentGateway\v1\Model\QueryPaymentRequest;
use Illuminate\Support\Facades\Log;

class DanaService
{
    protected Configuration $configuration;

    protected PaymentGatewayApi $api;

    public function __construct()
    {
        $this->configuration = new Configuration();

        $this->configuration->setApiKey(
            'PRIVATE_KEY_PATH',
            base_path(
                'storage/app/keys/dana_private_key.pem'
            )
        );

        $this->configuration->setApiKey(
            'ORIGIN',
            env('DANA_ORIGIN')
        );

        $this->configuration->setApiKey(
            'X_PARTNER_ID',
            env('X_PARTNER_ID')
        );

        $this->configuration->setApiKey(
            'DANA_ENV',
            env('DANA_ENV', 'SANDBOX')
        );

        $this->configuration->setApiKey(
            'X_DEBUG',
            env('X_DEBUG', 'true')
        );

        $this->api = new PaymentGatewayApi(
            null,
            $this->configuration
        );
    }

    /**
     * Membuat order pembayaran QRIS DANA.
     */
    public function createPaymentPage(
        int $amount,
        string $partnerReferenceNo
    ): array {

        if ($amount <= 0) {
            throw new \InvalidArgumentException(
                'Nominal pembayaran tidak valid.'
            );
        }

        if (strlen($partnerReferenceNo) > 64) {
            throw new \InvalidArgumentException(
                'Partner Reference No maksimal 64 karakter.'
            );
        }

        $merchantId = env('DANA_MERCHANT_ID');

        if (!$merchantId) {
            throw new \RuntimeException(
                'DANA_MERCHANT_ID belum dikonfigurasi.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | EXTERNAL STORE ID
        |--------------------------------------------------------------------------
        */

        $externalStoreId = env('DANA_EXTERNAL_STORE_ID');

        if (!$externalStoreId) {
            throw new \RuntimeException(
                'DANA_EXTERNAL_STORE_ID belum dikonfigurasi.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | MONEY
        |--------------------------------------------------------------------------
        */

        $money = new Money();

        $money->setValue(
            number_format(
                $amount,
                2,
                '.',
                ''
            )
        );

        $money->setCurrency('IDR');

        /*
        |--------------------------------------------------------------------------
        | ENV INFO
        |--------------------------------------------------------------------------
        */

        $envInfo = new EnvInfo();

        $envInfo->setSourcePlatform('IPG');
        $envInfo->setTerminalType('SYSTEM');

        /*
        |--------------------------------------------------------------------------
        | ORDER
        |--------------------------------------------------------------------------
        */

        $order = new OrderApiObject();

        $order->setOrderTitle(
            'Es Degan Kalcer'
        );

        /*
        |--------------------------------------------------------------------------
        | PENTING:
        | QRIS menggunakan scenario API
        |--------------------------------------------------------------------------
        */

        $order->setScenario('API');

        /*
        |--------------------------------------------------------------------------
        | ADDITIONAL INFO
        |--------------------------------------------------------------------------
        */

        $additionalInfo =
            new CreateOrderByApiAdditionalInfo();

        $additionalInfo->setMcc('5812');

        $additionalInfo->setEnvInfo(
            $envInfo
        );

        $additionalInfo->setOrder(
            $order
        );

        /*
        |--------------------------------------------------------------------------
        | RETURN URL
        |--------------------------------------------------------------------------
        */

        $urlParam = new UrlParam();

        $urlParam->setUrl(
            route('qris.return')
        );

        $urlParam->setType(
            'PAY_RETURN'
        );

        $urlParam->setIsDeeplink(
            'N'
        );

        /*
        |--------------------------------------------------------------------------
        | PAYMENT OPTION QRIS
        |--------------------------------------------------------------------------
        |
        | NETWORK_PAY = payment method
        | NETWORK_PAY_PG_QRIS = payment option QRIS
        |
        */

        $payOptionDetail = new PayOptionDetail();

        $payOptionDetail->setPayMethod(
            'NETWORK_PAY'
        );

        $payOptionDetail->setPayOption(
            'NETWORK_PAY_PG_QRIS'
        );

        $payOptionDetail->setTransAmount(
            $money
        );

        /*
        |--------------------------------------------------------------------------
        | CREATE REQUEST
        |--------------------------------------------------------------------------
        */

        $request = new CreateOrderRequest();

        $request->setPartnerReferenceNo(
            $partnerReferenceNo
        );

        $request->setMerchantId(
            $merchantId
        );

        $request->setAmount(
            $money
        );

        /*
        |--------------------------------------------------------------------------
        | Sandbox maksimal 30 menit.
        |--------------------------------------------------------------------------
        */

        $request->setValidUpTo(
            now('Asia/Jakarta')
                ->addMinutes(15)
                ->format(
                    'Y-m-d\TH:i:s+07:00'
                )
        );

        $request->setExternalStoreId(
            $externalStoreId
        );

        $request->setUrlParams([
            $urlParam
        ]);

        /*
        |--------------------------------------------------------------------------
        | INI YANG SEBELUMNYA BELUM ADA
        |--------------------------------------------------------------------------
        */

        $request->setPayOptionDetails([
            $payOptionDetail
        ]);

        $request->setAdditionalInfo(
            $additionalInfo
        );

        /*
        |--------------------------------------------------------------------------
        | LOG REQUEST
        |--------------------------------------------------------------------------
        */

        Log::info(
            'DANA QRIS CREATE ORDER REQUEST',
            [
                'partner_reference_no' =>
                    $partnerReferenceNo,

                'merchant_id' =>
                    $merchantId,

                'external_store_id' =>
                    $externalStoreId,

                'amount' =>
                    $money->getValue(),

                'pay_method' =>
                    'NETWORK_PAY',

                'pay_option' =>
                    'NETWORK_PAY_PG_QRIS',

                'valid_up_to' =>
                    $request->getValidUpTo(),

                'return_url' =>
                    route('qris.return'),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | CALL DANA
        |--------------------------------------------------------------------------
        */

        try {

            $response =
                $this->api->createOrder(
                    $request
                );

        } catch (\Throwable $e) {

            Log::error(
                'DANA CREATE QRIS ORDER EXCEPTION',
                [
                    'message' =>
                        $e->getMessage(),

                    'class' =>
                        get_class($e),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),

                    'partner_reference_no' =>
                        $partnerReferenceNo,
                ]
            );

            throw $e;
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        $responseCode =
            $response->getResponseCode();

        $responseMessage =
            $response->getResponseMessage();

        $referenceNo =
            $response->getReferenceNo();

        $returnedPartnerReferenceNo =
            $response->getPartnerReferenceNo();

        /*
        |--------------------------------------------------------------------------
        | CEK RESPONSE
        |--------------------------------------------------------------------------
        */

        if ($responseCode !== '2005400') {

            throw new \RuntimeException(
                'DANA gagal membuat QRIS: ' .
                $responseCode .
                ' - ' .
                $responseMessage
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PAYMENT CODE QRIS
        |--------------------------------------------------------------------------
        |
        | Untuk QRIS DANA:
        | additionalInfo.paymentCode
        |
        */

        $paymentCode = null;

        $additionalInfoResponse = null;

        if (
            method_exists(
                $response,
                'getAdditionalInfo'
            )
        ) {
            $additionalInfoResponse =
                $response->getAdditionalInfo();
        }

        if ($additionalInfoResponse) {

            /*
            |--------------------------------------------------------------
            | Jika object
            |--------------------------------------------------------------
            */

            if (
                is_object(
                    $additionalInfoResponse
                )
            ) {

                $methods = [
                    'getPaymentCode',
                    'getQrContent',
                    'getQRContent',
                    'getQrCode',
                    'getQRCode',
                ];

                foreach (
                    $methods
                    as $method
                ) {

                    if (
                        method_exists(
                            $additionalInfoResponse,
                            $method
                        )
                    ) {

                        $value =
                            $additionalInfoResponse
                                ->{$method}();

                        if (
                            !empty($value)
                        ) {

                            $paymentCode =
                                $value;

                            break;
                        }
                    }
                }
            }

            /*
            |--------------------------------------------------------------
            | Jika array
            |--------------------------------------------------------------
            */

            elseif (
                is_array(
                    $additionalInfoResponse
                )
            ) {

                $paymentCode =
                    $additionalInfoResponse[
                        'paymentCode'
                    ]
                    ??
                    $additionalInfoResponse[
                        'payment_code'
                    ]
                    ??
                    $additionalInfoResponse[
                        'qrContent'
                    ]
                    ??
                    $additionalInfoResponse[
                        'qr_content'
                    ]
                    ??
                    null;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | WEB REDIRECT URL
        |--------------------------------------------------------------------------
        |
        | Untuk QRIS tidak digunakan sebagai alur utama.
        |
        */

        $redirectUrl = null;

        if (
            method_exists(
                $response,
                'getWebRedirectUrl'
            )
        ) {

            $redirectUrl =
                $response->getWebRedirectUrl();
        }

        /*
        |--------------------------------------------------------------------------
        | LOG RESPONSE
        |--------------------------------------------------------------------------
        */

        Log::info(
            'DANA QRIS CREATE ORDER RESPONSE',
            [
                'response_code' =>
                    $responseCode,

                'response_message' =>
                    $responseMessage,

                'reference_no' =>
                    $referenceNo,

                'partner_reference_no' =>
                    $returnedPartnerReferenceNo,

                'payment_code' =>
                    $paymentCode,

                'web_redirect_url' =>
                    $redirectUrl,

                'additional_info' =>
                    $additionalInfoResponse,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | QRIS WAJIB MENGHASILKAN PAYMENT CODE
        |--------------------------------------------------------------------------
        */

        if (!$paymentCode) {

            throw new \RuntimeException(
                'DANA berhasil membuat order tetapi paymentCode QRIS tidak ditemukan. ' .
                'Periksa DANA_EXTERNAL_STORE_ID dan konfigurasi QRIS di Sandbox.'
            );
        }

        return [

            'reference_no' =>
                $referenceNo,

            'partner_reference_no' =>
                $returnedPartnerReferenceNo
                ?: $partnerReferenceNo,

            'redirect_url' =>
                $redirectUrl,

            'payment_code' =>
                $paymentCode,

            'expired_at' =>
                $request->getValidUpTo(),
        ];
    }

    /**
     * Query status pembayaran.
     */
    public function queryPayment(
        string $partnerReferenceNo
    ): array {

        $request =
            new QueryPaymentRequest();

        $request->setOriginalPartnerReferenceNo(
            $partnerReferenceNo
        );

        $request->setMerchantId(
            env('DANA_MERCHANT_ID')
        );

        $request->setServiceCode(
            '54'
        );

        try {

            $response =
                $this->api->queryPayment(
                    $request
                );

        } catch (\Throwable $e) {

            Log::error(
                'DANA QUERY PAYMENT EXCEPTION',
                [
                    'message' =>
                        $e->getMessage(),

                    'class' =>
                        get_class($e),

                    'partner_reference_no' =>
                        $partnerReferenceNo,
                ]
            );

            throw $e;
        }

        return [

            'status' =>
                $response
                    ->getLatestTransactionStatus(),

            'reference_no' =>
                $response
                    ->getOriginalReferenceNo(),

            'partner_reference_no' =>
                $response
                    ->getOriginalPartnerReferenceNo(),

            'response_code' =>
                $response
                    ->getResponseCode(),

            'response_message' =>
                $response
                    ->getResponseMessage(),
        ];
    }
}