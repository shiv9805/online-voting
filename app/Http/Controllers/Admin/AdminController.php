<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\CandidateRequest;

class AdminController extends Controller
{
    public function dashboard()
    {
    $candidates = Candidate::all();
    $requests = CandidateRequest::where('status', 'pending')->latest()->get();

    $chartCandidates = Candidate::select('name', 'votes')->get();
    $names = $chartCandidates->pluck('name');
    $votes = $chartCandidates->pluck('votes');
    return view('admin.candidates.index', compact('candidates', 'requests', 'names', 'votes'));
    }
}
