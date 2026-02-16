<!DOCTYPE html>
<html>
<head>
    <title>Announcement</title>
</head>
<body>
    <h2>{{ $announcement->title }}</h2>
    <p>{{ $announcement->content }}</p>
    <hr>
    <p><small>Sent to {{ ucfirst($announcement->target_audience) }}</small></p>
</body>
</html>
