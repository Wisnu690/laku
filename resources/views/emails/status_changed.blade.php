<!DOCTYPE html>
<html>
<head>
    <title>Update Status Lamaran</title>
</head>
<body>
    <h2>Halo, {{ $application->user->name }}!</h2>
    
    <p>Ada update terbaru mengenai lamaran kerja kamu untuk posisi <strong>{{ $application->job->title ?? 'Pekerjaan' }}</strong>.</p>
    
    <p>Status lamaran kamu saat ini telah berubah menjadi:</p>
    
    <h3 style="color: blue;">{{ $application->status }}</h3>
    
    <p>Silakan login ke akun Laku kamu untuk melihat detail selengkapnya.</p>
    
    <p>Terima kasih,<br>
    Tim Laku</p>
</body>
</html>