<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vote for Your Favorite Candidate</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(120deg, #4e73df, #1cc88a);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #fff;
        }
        h1 {
            margin-top: 50px;
            font-size: 2.5rem;
        }
        .container {
            background: #fff;
            color: #333;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 30px;
            width: 80%;
            max-width: 800px;
            margin-top: 30px;
        }
        .candidate {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        .candidate:last-child {
            border-bottom: none;
        }
        button {
            background-color: #4e73df;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background-color: #2e59d9;
        }
        .footer {
            margin-top: 50px;
            color: #eee;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <h1>🗳️ Vote for Your Favorite Candidate</h1>

    @if(auth()->check())
    <a href="{{ route('candidate.apply') }}">Apply as Candidate</a>
@endif


    <div class="container">
    {{-- Flash Messages --}}
    @if(session('success'))
        <p style="color: green; text-align: center;">{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p style="color: red; text-align: center;">{{ session('error') }}</p>
    @endif

    {{-- If already voted --}}
    @if($hasVoted)
        <p style="text-align:center; font-weight:bold; color:green; margin-bottom:20px;">
             You have already voted. Thank you for your participation!
        </p>
    @endif

    {{-- Candidate Cards --}}
    @foreach($candidates as $candidate)
        <div class="candidate" style="border:1px solid #ccc; border-radius:10px; padding:15px; margin:10px; display:flex; justify-content:space-between; align-items:center;">
            <div>
                <h3 style="margin:0;">{{ $candidate->name }}</h3>
                <p style="margin:5px 0;">{{ $candidate->description }}</p>
                <p style="font-weight:bold;">Votes: {{ $candidate->votes }}</p>
            </div>

            {{-- Only show button if not voted --}}
            @if(!$hasVoted)
                <form action="{{ route('vote.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="candidate_id" value="{{ $candidate->id }}">
                    <button type="submit"
                        style="background-color:#4e73df; color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer;">
                        Vote
                    </button>
                </form>
            @endif
        </div>
    @endforeach
</div>


    @if(session('success'))
        <p style="color: lightgreen; margin-top:20px;">{{ session('success') }}</p>
    @endif

    <div class="footer">
        <p>Made BY Dhaka </p>
    </div>
</body>
</html>
