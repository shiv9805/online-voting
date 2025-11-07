<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Public Login - Vote System</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            width: 350px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            background-color: #4e73df;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            margin-top: 15px;
            cursor: pointer;
            font-size: 15px;
        }
        button:hover {
            background-color: #2e59d9;
        }
        .apply-btn {
            display: block;
            text-align: center;
            background-color: #1cc88a;
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 5px;
            margin-top: 12px;
            transition: background-color 0.3s ease;
        }
        .apply-btn:hover {
            background-color: #17a673;
        }
        p {
            text-align: center;
            color: red;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Voter Login</h2>

        {{-- Flash Error Message --}}
        @if(session('error'))
            <p>{{ session('error') }}</p>
        @endif

        {{-- Login Form --}}
        <form action="{{ route('vote.login.submit') }}" method="POST">
            @csrf
            <label>Your Email:</label>
            <input type="email" name="email" placeholder="Enter your email" required>
            <label>Your Password:</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit">Login to Vote</button>
        </form>

        {{-- Apply as Candidate Button --}}
        <a href="{{ route('candidate.request') }}" class="apply-btn">Apply as Candidate</a>

        {{-- Admin Login Link --}}
        <p style="text-align:center; margin-top:15px; color:black;">
            Admin? <a href="{{ route('admin.login') }}" style="color:#4e73df; text-decoration:none;">Go to Admin Login</a>
        </p>
    </div>
</body>
</html>
