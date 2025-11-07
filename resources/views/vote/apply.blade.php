<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply as Candidate</title>
    <style>
        /* Import Google Font */
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 15px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
        }

        h2 {
            margin-bottom: 25px;
            color: #333;
            font-weight: 700;
        }

        input, textarea {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: border 0.3s;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #4e73df;
            box-shadow: 0 0 5px rgba(78,115,223,0.5);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #1cc88a, #17a673);
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        button:hover {
            background: linear-gradient(90deg, #17a673, #138f6b);
            transform: translateY(-2px);
        }

        p.message {
            margin-bottom: 15px;
            font-weight: 500;
        }

        p.message.success {
            color: #1cc88a;
        }

        p.message.error {
            color: #e74a3b;
        }

        .link {
            display: inline-block;
            margin-top: 15px;
            font-size: 14px;
            color: #4e73df;
            text-decoration: none;
            transition: color 0.3s;
        }

        .link:hover {
            color: #2e59d9;
        }

        @media (max-width: 480px) {
            .container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Apply as a Candidate</h2>

        @if(session('error'))
            <p class="message error">{{ session('error') }}</p>
        @endif

        @if(session('success'))
            <p class="message success">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('candidate.request.store') }}">
            @csrf
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="text" name="party" placeholder="Party Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="description" placeholder="Your Manifesto (optional)"></textarea>
            <button type="submit">Submit Request</button>
        </form>

        <a class="link" href="{{ route('vote.login') }}">Back to Login</a>
    </div>
</body>
</html>
