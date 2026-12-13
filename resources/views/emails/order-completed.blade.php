<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pesanan selesai</title>
</head>
<body style="margin:0;background:#f4f6f8;font-family:Arial,sans-serif;color:#1f2937">
    <div style="max-width:600px;margin:24px auto;background:#ffffff;border-radius:10px;padding:28px">
        <h1 style="margin-top:0;font-size:22px">Pesanan Anda Sudah Selesai</h1>
        <p>Halo <strong>{{ $order->customer->name }}</strong>,</p>
        <p>Pesanan <strong>{{ $order->code }}</strong> telah selesai diproduksi dan siap diserahkan kepada Anda.</p>
        <p style="margin:20px 0;padding:12px;background:#f1f5f9;border-radius:6px">
            <strong>Status:</strong> Diserahkan<br>
            <strong>Kode pesanan:</strong> {{ $order->code }}
        </p>
        <p>Terima kasih telah mempercayakan pesanan Anda kepada SipzStore.</p>
        <p style="color:#6b7280;font-size:13px;margin-bottom:0">Email ini dikirim otomatis oleh sistem SipzStore.</p>
    </div>
</body>
</html>
