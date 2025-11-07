<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Candidates & Votes</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f5f7fa;
        margin: 0;
        padding: 0;
        color: #333;
    }

    header {
        background-color: #4e73df;
        color: #fff;
        padding: 20px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    header h1 { margin: 0; font-size: 1.8rem; }
    header button {
        background: #dc3545;
        color: white;
        border: none;
        padding: 8px 18px;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s;
    }
    header button:hover { background: #b02a37; }

    main { padding: 30px 50px; max-width: 1300px; margin: auto; }

    h2 {
        margin-top: 40px;
        color: #2c3e50;
        text-align: center;
        font-size: 1.6rem;
    }

    .add-btn {
        background-color: #1cc88a;
        color: white;
        text-decoration: none;
        padding: 10px 18px;
        border-radius: 6px;
        display: inline-block;
        margin-bottom: 15px;
        font-weight: bold;
        transition: background 0.3s;
    }
    .add-btn:hover { background-color: #17a673; }

    .card {
        background: #fff;
        border-radius: 15px;
        padding: 25px;
        margin-top: 25px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        transition: transform 0.2s;
    }
    .card:hover { transform: translateY(-3px); }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 15px;
    }
    th, td {
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid #e0e0e0;
    }
    th {
        background-color: #4e73df;
        color: #fff;
        font-weight: 600;
        font-size: 14px;
    }
    tr {
        transition: background-color 0.3s ease;
    }
    tr:hover {
        background-color: #eef2ff;
        cursor: pointer;
    }
    td:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
    td:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }

    button {
        padding: 6px 14px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        margin-right: 4px;
        font-weight: bold;
        transition: all 0.2s;
    }
    .edit-btn { background-color: #f6c23e; color: #fff; }
    .edit-btn:hover { background-color: #dda20a; }
    .delete-btn { background-color: #e74a3b; color: #fff; }
    .delete-btn:hover { background-color: #c42f2f; }
    .approve-btn { background-color: #1cc88a; color: #fff; }
    .approve-btn:hover { background-color: #17a673; }
    .reject-btn { background-color: #858796; color: #fff; }
    .reject-btn:hover { background-color: #6c6c7a; }

    .alert {
        padding: 12px 18px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-weight: 500;
    }
    .alert-success { background: #d1e7dd; color: #0f5132; }
    .alert-error { background: #f8d7da; color: #842029; }
    .alert-info { background: #cff4fc; color: #055160; }

    .chart-card {
        margin-top: 40px;
        border-radius: 20px;
        padding: 30px;
        background: #fff;
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }
    canvas { width: 100% !important; height: 400px !important; }
</style>
</head>
<body>

<header>
    <h1>Admin Dashboard</h1>
    <form action="{{ route('admin.logout') }}" method="GET">
        <button type="submit">Logout</button>
    </form>
</header>

<main>
    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    {{-- Chart Section --}}
    <h2>📊 Vote Statistics</h2>
    <div class="chart-card">
        <canvas id="voteChart"></canvas>
    </div>

    {{-- Approved Candidates --}}
    <div class="card">
        <h2>Approved Candidates</h2>
        <a href="{{ route('candidates.create') }}" class="add-btn">+ Add New Candidate</a>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Party</th>
                <th>Email</th>
                <th>Description</th>
                <th>Votes</th>
                <th>Actions</th>
            </tr>
            @forelse($candidates as $candidate)
            <tr>
                <td>{{ $candidate->id }}</td>
                <td>{{ $candidate->name }}</td>
                <td>{{ $candidate->party }}</td>
                <td>{{ $candidate->email ?? '—' }}</td>
                <td>{{ $candidate->description ?? '—' }}</td>
                <td>{{ intval($candidate->votes) }}</td>
                <td>
                    <a href="{{ route('candidates.edit', $candidate->id) }}"><button class="edit-btn">Edit</button></a>
                    <form action="{{ route('candidates.destroy', $candidate->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="delete-btn" onclick="return confirm('Delete this candidate?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;">No candidates found.</td></tr>
            @endforelse
        </table>
    </div>

    {{-- Pending Requests --}}
    <div class="card">
        <h2>Pending Candidate Requests</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Party</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
            @forelse($requests as $req)
            <tr>
                <td>{{ $req->id }}</td>
                <td>{{ $req->name }}</td>
                <td>{{ $req->party }}</td>
                <td>{{ $req->email ?? '—' }}</td>
                <td>
                    <form action="{{ route('candidates.update', $req->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <input type="hidden" name="action" value="approve">
                        <button class="approve-btn">Approve</button>
                    </form>
                    <form action="{{ route('candidates.update', $req->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <input type="hidden" name="action" value="reject">
                        <button class="reject-btn">Reject</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;">No pending requests.</td></tr>
            @endforelse
        </table>
    </div>

</main>

<script>
const ctx = document.getElementById('voteChart').getContext('2d');
const data = @json($votes->map(fn($v)=> (int)$v)->all());
const labels = @json($names);

const gradientColors = data.map(() => {
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(78,115,223,0.9)');
    gradient.addColorStop(0.5, 'rgba(54,162,235,0.7)');
    gradient.addColorStop(1, 'rgba(78,115,223,0.5)');
    return gradient;
});

Chart.register({
    id: 'barShadow',
    beforeDraw(chart) {
        const ctx = chart.ctx;
        chart.data.datasets.forEach((dataset, datasetIndex) => {
            const meta = chart.getDatasetMeta(datasetIndex);
            meta.data.forEach((bar) => {
                ctx.save();
                ctx.shadowColor = 'rgba(0,0,0,0.3)';
                ctx.shadowBlur = 8;
                ctx.shadowOffsetX = 3;
                ctx.shadowOffsetY = 3;
                ctx.fillStyle = bar.options.backgroundColor;
                ctx.fillRect(bar.x - bar.width / 2, bar.y, bar.width, chart.chartArea.bottom - bar.y);
                ctx.restore();
            });
        });
    }
});

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Votes',
            data: data,
            backgroundColor: gradientColors,
            borderColor: 'rgba(78,115,223,1)',
            borderWidth: 2,
            borderRadius: 10,
            barThickness: 40, // <-- fixed width in pixels
            hoverBackgroundColor: gradientColors
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: true, position: 'top', labels: { color: '#2c3e50', font: { size: 14, weight: 'bold' } } },
            tooltip: { backgroundColor: '#1e90ff', titleFont: { size: 14 }, bodyFont: { size: 13 }, padding: 10, cornerRadius: 8 }
        },
        scales: {
            x: {
                ticks: { color: '#34495e', font: { size: 13 } },
                grid: { display: false }
            },
            y: {
                beginAtZero: true,
                ticks: { 
                    color: '#34495e',
                    font: { size: 13 },
                    stepSize: 1,
                    callback: value => Number(value).toFixed(0)
                },
                grid: { color: 'rgba(0,0,0,0.05)' }
            }
        }
    },
    plugins: ['barShadow']
});

</script>

</body>
</html>
