<!-- @extends('Layout.organizers') -->

@section('content')
<head>
    <title>Certificate</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 60px; }
        .certificate-box { border: 8px solid #f82249; padding: 40px; border-radius: 30px; }
        h2 { color: #f82249; margin-bottom: 30px; }
        .info { margin-bottom: 20px; font-size: 1.2rem; }
        .cert-text { margin: 40px 0; font-size: 1.3rem; }
    </style>
</head>
<body>
    <div class="certificate-box">
        <h2>Certificate of Participation</h2>
        <div class="info">
            <strong>Student:</strong> {{ $student->name }}<br>
            <strong>Event:</strong> {{ $event->title }}<br>
            <strong>Date:</strong> {{ \Carbon\Carbon::parse($event->date)->format('d-m-Y') }}
        </div>
        <div class="cert-text">
            {!! nl2br(e($certificate_text)) !!}
        </div>
        <div style="margin-top:60px;">
            <strong>Organizer Signature</strong>
        </div>
    </div>

@endsection