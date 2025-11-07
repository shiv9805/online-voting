<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Candidate Requests</title>
</head>
<body>
    <h1>Candidate Requests</h1>

@if(session('success')) <div>{{ session('success') }}</div> @endif
@if(session('info')) <div>{{ session('info') }}</div> @endif

<table border="1">
    <tr>
        <th>User ID</th>
        <th>Name</th>
        <th>Party</th>
        <th>Manifesto</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    @foreach($requests as $req)
    <tr>
        <td>{{ $req->email }}</td>
        <td>{{ $req->name }}</td>
        <td>{{ $req->party }}</td>
        <td>{{ $req->manifesto }}</td>
        <td>{{ ucfirst($req->status) }}</td>
        <td>
            @if($req->status == 'pending')
            <form method="POST" action="{{ route('admin.candidate.requests.update', $req->id) }}">
                @csrf
                @method('PUT')
                <button name="action" value="approve">✅ Approve</button>
                <button name="action" value="reject">❌ Reject</button>
            </form>
            @else
                {{ ucfirst($req->status) }}
            @endif
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>