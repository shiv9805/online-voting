<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Candidate</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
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
            display: block;
            margin-top: 10px;
        }
        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #1cc88a;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #17a673;
        }
    </style>
</head>
<body>
    <header>
        <h2>Add New Candidate</h2>
        <nav>
            <a href="{{ route('candidates.index') }}">🏠 Dashboard</a>
            <a href="{{ route('admin.logout') }}">🚪 Logout</a>
        </nav>
    </header>

    <form action="{{ route('candidates.store') }}" method="POST">
        @csrf

        <label>Name:</label>
        <input type="text" name="name" placeholder="Enter candidate name" required>

        <label>Party:</label>
        <input type="text" name="party" placeholder="Enter party name" required>

        <label>Email:</label>
        <input type="email" name="email" placeholder="email">

        <label>Description:</label>
        <textarea name="description" rows="4" placeholder="Enter description (optional)"></textarea>

        <button type="submit">Add Candidate</button>
    </form>
</body>
</html>
