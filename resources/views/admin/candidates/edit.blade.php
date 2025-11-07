<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Candidate</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
        }
        header {
            background-color: #4e73df;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }
        form {
            background-color: white;
            width: 400px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }
        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #f6c23e;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #dda20a;
        }
    </style>
</head>
<body>
    <header>
        <h2>Edit Candidate</h2>
        <nav>
            <a href="{{ route('candidates.index') }}">🏠 Dashboard</a>
            <a href="{{ route('admin.logout') }}">🚪 Logout</a>
        </nav>
    </header>

    <form action="{{ route('candidates.updateCandidate', $candidate->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name:</label>
        <input type="text" name="name" value="{{ $candidate->name }}" required>

        <label>Party:</label>
        <input type="text" name="party" value="{{ $candidate->party }}" required>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $candidate->email }}">

        <label>Description:</label>
        <textarea name="description" rows="4">{{ $candidate->description }}</textarea>

        <button type="submit">Update Candidate</button>
    </form>
</body>
</html>
