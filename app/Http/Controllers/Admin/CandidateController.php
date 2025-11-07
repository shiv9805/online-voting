<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CandidateRequest;
use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Support\Facades\Mail;
use App\Mail\VoteMail;

class CandidateController extends Controller
{
    /**
     * Show all approved candidates and pending requests
     */
    public function index()
    {
        $candidates = Candidate::all();
        $requests = CandidateRequest::where('status', 'pending')->latest()->get();
        $chartCandidates = Candidate::select('name', 'votes')->get();
        $names = $chartCandidates->pluck('name');
        $votes = $chartCandidates->pluck('votes');

        return view('admin.candidates.index', compact('candidates', 'requests', 'names', 'votes'));
    }

    /**
     * Approve or reject candidate requests
     */
    public function update(Request $request, $id)
    {
        $candidateRequest = CandidateRequest::findOrFail($id);

        if ($request->action === 'approve') {
            
            if (!empty($candidateRequest->email) && Candidate::where('email', $candidateRequest->email)->exists()) {
                return back()->with('error', 'A candidate with this email already exists.');
            }

            // Approve request
            $candidateRequest->update(['status' => 'approved']);

            // Create candidate record
            Candidate::create([
                'name' => $candidateRequest->name,
                'party' => $candidateRequest->party,
                'email' => $candidateRequest->email,
                'description' => $candidateRequest->description ?? null,
                'votes' => 0,
            ]);

            Mail::to($candidateRequest->email)->send(new VoteMail("Candidate Request","Your candidate request has been approved."));

            return back()->with('success', 'Request approved and candidate added!');
        }

        if ($request->action === 'reject') {
            $candidateRequest->update(['status' => 'rejected']);
            Mail::to($candidateRequest->email)->send(new VoteMail("Candidate Request","Your candidate request has been rejected."));
            return back()->with('info', 'Request rejected.');
        }

        return back()->with('error', 'Invalid action.');
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.candidates.create');
    }

    /**
     * Store a new candidate manually (by Admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'party' => 'required|string|max:255',
            'email' => 'email',
            'description' => 'nullable|string',
        ]);

        // Prevent using email of someone who has voted
        if (!empty($request->email) && Vote::where('voter_email', $request->email)->exists()) {
            return back()->with('error', 'This email has already been used to vote. Cannot use as candidate.');
        }

        // Prevent duplicate candidate emails
        if (!empty($request->email) && Candidate::where('email', $request->email)->exists()) {
            return back()->with('error', 'A candidate with this email already exists.');
        }

        echo "adding candidate";
        Candidate::create([
            'name' => $request->name,
            'party' => $request->party,
            'email' => $request->email,
            'description' => $request->description,
            'votes' => 0,
        ]);
        Mail::to($request->email)->send(new VoteMail("Candidate Selected","Your has been selected as a candidate"));

        return redirect()->route('candidates.index')->with('success', 'Candidate added successfully!');
    }

    /**
     * Edit a candidate
     */
    public function edit($id)
    {
        $candidate = Candidate::findOrFail($id);
        return view('admin.candidates.edit', compact('candidate'));
    }

    /**
     * Update candidate details
     */
    public function updateCandidate(Request $request, $id)
    {
        $candidate = Candidate::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'party' => 'required|string|max:255',
            'email' => 'email',
            'description' => 'nullable|string',
        ]);

        // Prevent duplicate email when updating
        if (!empty($request->email) && Candidate::where('email', $request->email)->where('id', '!=', $id)->exists()) {
            return back()->with('error', 'Another candidate already uses this email.');
        }

        $candidate->update([
            'name' => $request->name,
            'party' => $request->party,
            'email' => $request->email,
            'description' => $request->description,
        ]);

        return redirect()->route('candidates.index')->with('success', 'Candidate updated successfully!');
    }

    /**
     * Delete candidate
     */
    public function destroy($id)
    {
        $candidate = Candidate::findOrFail($id);
        $candidate->delete();

        return redirect()->route('candidates.index')->with('success', 'Candidate deleted successfully!');
    }
}
