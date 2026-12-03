<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pembayaran QRIS - Es Degan Kalcer</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>
        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f7f6;
        }

        .payment-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .payment-card {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .payment-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 12px;
            border-radius: 50%;
            background: #e8f7ee;
            color: #198754;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .payment-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .payment-subtitle {
            font-size: 13px;
            color: #6c757d;
        }

        .amount-label {
            font-size: 13px;
            color: #6c757d;
            margin-top: 24px;
        }

        .amount {
            font-size: 28px;
            font-weight: 700;
            color: #198754;
            margin-top: 2px;
        }

        .qr-wrapper {
            width: 250px;
            height: 250px;
            margin: 25px auto 20px;
            padding: 12px;
            background: #ffffff;
            border: 1px solid #e9ecef;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #qrisCanvas {
            width: 220px;
            height: 220px;
        }

        .instruction {
            font-size: 13px;
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .payment-status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border-radius: 30px;
            background: #fff8e1;
            color: #856404;
            font-size: 13px;
            font-weight: 500;
        }

        .status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #ffc107;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% {
                opacity: 1;
            }

            50% {
                opacity: .35;
            }

            100% {
                opacity: 1;
            }
        }

        .cancel-button {
            margin-top: 25px;
        }

        .reference {
            margin-top: 18px;
            font-size: 11px;
            color: #adb5bd;
            word-break: break-all;
        }

        .success-state {
            display: none;
        }

        .success-icon {
            width: 75px;
            height: 75px;
            margin: 10px auto 20px;
            border-radius: 50%;
            background: #d1e7dd;
            color: #198754;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        .failed-state {
            display: none;
        }

        .failed-icon {
            width: 75px;
            height: 75px;
            margin: 10px auto 20px;
            border-radius: 50%;
            background: #f8d7da;
            color: #dc3545;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        .payment-code {
            margin-top: 12px;
            font-size: 10px;
            color: #adb5bd;
            word-break: break-all;
        }

        @media (max-width: 480px) {
            .payment-card {
                padding: 25px 20px;
            }

            .qr-wrapper {
                width: 220px;
                height: 220px;
            }

            #qrisCanvas {
                width: 190px;
                height: 190px;
            }
        }
    </style>
</head>

<body>

<div class="payment-page">
    <div class="payment-card">

        <div id="waitingState">

            <div class="payment-icon">
                <i class="bi bi-qr-code"></i>
            </div>

            <div class="payment-title">
                Pembayaran QRIS
            </div>

            <div class="payment-subtitle">
                Es Degan Kalcer
            </div>

            <div class="amount-label">
                Total pembayaran
            </div>

            <div class="amount">
                Rp{{ number_format($amount ?? 0, 0, ',', '.') }}
            </div>

            <div class="qr-wrapper">

                @if(!empty($paymentCode))

                    <canvas
                        id="qrisCanvas"
                        width="220"
                        height="220"
                    ></canvas>

                @else

                    <div class="text-center text-danger">

                        <i
                            class="bi bi-exclamation-circle fs-1 d-block mb-2"
                        ></i>

                        <small>
                            Payment Code QRIS tidak tersedia.
                        </small>

                    </div>

                @endif

            </div>

            @if(!empty($paymentCode))
                <div class="payment-code">
                    Payment Code:
                    {{ $paymentCode }}
                </div>
            @endif

            <div class="instruction mt-3">
                Silakan scan QR Code menggunakan aplikasi
                pembayaran yang mendukung QRIS.
            </div>

            <div class="payment-status">
                <span class="status-dot"></span>

                <span id="statusText">
                    Menunggu pembayaran...
                </span>
            </div>

            <div class="cancel-button">
                <button
                    type="button"
                    class="btn btn-outline-secondary btn-sm px-4"
                    onclick="cancelPayment()"
                >
                    <i class="bi bi-x-circle me-1"></i>
                    Batalkan Pembayaran
                </button>
            </div>

            @if(!empty($partnerReferenceNo))
                <div class="reference">
                    ID Pembayaran:
                    {{ $partnerReferenceNo }}
                </div>
            @endif

        </div>

        <div id="successState" class="success-state">

            <div class="success-icon">
                <i class="bi bi-check-lg"></i>
            </div>

            <div class="payment-title">
                Pembayaran Berhasil
            </div>

            <div class="payment-subtitle mt-2">
                Pembayaran QRIS telah berhasil diterima.
            </div>

            <div class="amount mt-4">
                Rp{{ number_format($amount ?? 0, 0, ',', '.') }}
            </div>

            @if(!empty($partnerReferenceNo))
                <div class="reference">
                    ID Pembayaran:
                    {{ $partnerReferenceNo }}
                </div>
            @endif

            <div class="mt-4">
                <button
                    type="button"
                    class="btn btn-success w-100"
                    onclick="finishPayment()"
                >
                    <i class="bi bi-check-circle me-1"></i>
                    Selesai
                </button>
            </div>

        </div>

        <div id="failedState" class="failed-state">

            <div class="failed-icon">
                <i class="bi bi-x-lg"></i>
            </div>

            <div class="payment-title">
                Pembayaran Tidak Berhasil
            </div>

            <div class="payment-subtitle mt-2">
                Pembayaran tidak dapat diselesaikan.
            </div>

            <div class="mt-4">
                <button
                    type="button"
                    class="btn btn-dark w-100"
                    onclick="backToKasir()"
                >
                    Kembali ke Kasir
                </button>
            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>

<script>
    const partnerReferenceNo =
        @json($partnerReferenceNo ?? null);

    const referenceNo =
        @json($referenceNo ?? null);

    const amount =
        Number(@json($amount ?? 0));

    const paymentCode =
        @json($paymentCode ?? null);

    const expiredAt =
        @json($expiredAt ?? null);

    let checkingPayment = false;
    let paymentFinished = false;

    function generateQRCode() {

        if (!paymentCode) {

            console.error(
                "Payment Code QRIS kosong."
            );

            return;
        }

        const canvas =
            document.getElementById(
                "qrisCanvas"
            );

        if (!canvas) {

            console.error(
                "Canvas QRIS tidak ditemukan."
            );

            return;
        }

        console.log(
            "Generating QRIS:",
            paymentCode
        );

        QRCode.toCanvas(
            canvas,
            paymentCode,
            {
                width: 220,
                margin: 2,
                errorCorrectionLevel: "M"
            },
            function(error) {

                if (error) {

                    console.error(
                        "QR CODE ERROR:",
                        error
                    );

                    const wrapper =
                        document.querySelector(
                            ".qr-wrapper"
                        );

                    wrapper.innerHTML = `
                        <div class="text-center text-danger">
                            <i class="bi bi-exclamation-circle fs-1 d-block mb-2"></i>
                            <small>
                                QR Code gagal dibuat.
                            </small>
                        </div>
                    `;

                    return;
                }

                console.log(
                    "QRIS berhasil dibuat."
                );
            }
        );
    }

    async function checkPaymentStatus() {
        if (
            checkingPayment ||
            paymentFinished ||
            !partnerReferenceNo
        ) {
            return;
        }

        checkingPayment = true;

        try {
            const csrfToken =
                document.querySelector(
                    'meta[name="csrf-token"]'
                ).getAttribute("content");

            const response = await fetch(
                "{{ route('qris.status') }}",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": csrfToken
                    },
                    body: JSON.stringify({
                        partner_reference_no:
                            partnerReferenceNo
                    })
                }
            );

            const result =
                await response.json();

            if (
                !response.ok ||
                !result.success
            ) {
                throw new Error(
                    result.message ||
                    "Gagal memeriksa status pembayaran."
                );
            }

            console.log(
                "DANA PAYMENT STATUS:",
                result
            );

            const status =
                String(result.status ?? "");

            if (
                status === "00" ||
                status === "02"
            ) {
                paymentFinished = true;

                document.getElementById(
                    "waitingState"
                ).style.display = "none";

                document.getElementById(
                    "successState"
                ).style.display = "block";

                return;
            }

            if (
                status === "05"
            ) {
                paymentFinished = true;

                document.getElementById(
                    "waitingState"
                ).style.display = "none";

                document.getElementById(
                    "failedState"
                ).style.display = "block";

                return;
            }

            document.getElementById(
                "statusText"
            ).innerText =
                "Menunggu pembayaran...";
        } catch (error) {
            console.error(
                "CHECK PAYMENT ERROR:",
                error
            );
        } finally {
            checkingPayment = false;
        }
    }

    function cancelPayment() {
        if (
            !confirm(
                "Batalkan pembayaran QRIS?"
            )
        ) {
            return;
        }

        paymentFinished = true;

        window.location.href =
            "{{ route('kasir.kasir') }}";
    }

    function backToKasir() {
        window.location.href =
            "{{ route('kasir.kasir') }}";
    }

    function finishPayment() {
        window.location.href =
            "{{ route('kasir.kasir') }}";
    }

    generateQRCode();

    if (partnerReferenceNo) {
        checkPaymentStatus();

        setInterval(
            checkPaymentStatus,
            3000
        );
    }
</script>

</body>
</html>