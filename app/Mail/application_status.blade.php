<!DOCTYPE html>
<html>
<head>
    <title>Notifikasi Lamaran</title>
</head>
<body style="font-family: sans-serif; padding: 20px; color: #333;">

    <h3>Halo, {{ $application->user->name }}</h3>

    <p>Status lamaran kamu di <strong>Laku Jobs</strong> untuk posisi:</p>
    
    <div style="background: #f0fdf4; padding: 15px; border-radius: 8px; border: 1px solid #bbf7d0;">
        <h2 style="margin: 0; color: #166534;">{{ $application->job->title }}</h2>
        <p style="margin: 5px 0 0 0;">Status Baru: <strong>{{ $application->status }}</strong></p>
    </div>

    <p>Silakan login untuk detail lebih lanjut.</p>
    <p style="color: #888; font-size: 12px;">- Tim HRD Laku -</p>

</body>
</html>