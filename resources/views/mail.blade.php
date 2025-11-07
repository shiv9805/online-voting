<!DOCTYPE html>
<html>
<head>
    <title>{{ $sub }}</title>
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .title {
            color: #28a745;
            margin-bottom: 10px;
        }
        .message {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2 class="title">{{ $sub }}</h2>
        <p class="message">{{ $msg }}</p>
        <p>Regards,<br><strong>Voting System</strong></p>
    </div>
</body>
</html>
