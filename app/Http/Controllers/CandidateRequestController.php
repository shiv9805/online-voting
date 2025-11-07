<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CandidateRequest;
use App\Models\Vote;
use App\Models\Candidate;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\VoteMail;

class CandidateRequestController extends Controller
{
    public function create()
    {
        // only logged-in voters can see this
        if (!Session::has('voter_email')) {
            return redirect()->route('vote.login')->with('error', 'Please login as voter first.');
        }

        $email = Session::get('voter_email');

        // check if already applied
        if (CandidateRequest::where('email', $email)->where('status', '!=', 'rejected')->exists()) {
            return redirect()->route('vote.index')->with('error', 'You already applied to be a candidate.');
        }

        // check if already a candidate
        if (Candidate::where('email', $email)->exists()) {
            return redirect()->route('vote.index')->with('error', 'You are already a candidate.');
        }

        // check if already voted
        if (Vote::where('voter_email', $email)->exists()) {
            return redirect()->route('vote.index')->with('error', 'You have already voted and cannot apply as a candidate.');
        }

        return view('vote.apply');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'party' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $email = Session::get('voter_email');

        // double-check same rules before creating
        if (CandidateRequest::where('email', $email)->where('status', '!=', 'rejected')->exists() ||
            Candidate::where('email', $email)->exists() ||
            Vote::where('voter_email', $email)->exists()) {
            return redirect()->route('vote.index')->with('error', 'You cannot apply again or after voting.');
        }

        CandidateRequest::create([
            'name' => $request->name,
            'party' => $request->party,
            'email' => $email,
            'description' => $request->description,
            'status' => 'pending',
        ]);
        Mail::to($email)->send(new VoteMail("Candidate Request","Your request as a candidate has been submitted successfully."));

        return redirect()->route('vote.index')->with('success', 'Your candidate request has been submitted.');
    }
}
