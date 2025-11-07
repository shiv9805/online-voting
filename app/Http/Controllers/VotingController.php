<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\VoteMail;

class VotingController extends Controller
{
    /**
     * Show voter login form
     */
    public function login()
    {
        // Clear any previous admin session
        Session::forget('is_admin');
        Session::forget('admin_name');

        return view('vote.login');
    }

    /**
     * Handle voter login
     */
    public function doLogin(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:4'
    ]);

    // Save voter session
    Session::put('voter_email', $request->email);
    Session::put('voter_password', $request->password);

    return redirect()->route('vote.index');
}

    /**
     * Show all candidates to the voter
     */
    public function index()
    {
        if (!Session::has('voter_email')) {
            return redirect()->route('vote.login')->with('error', 'Please log in to vote.');
        }

        $email = Session::get('voter_email');
        $candidates = Candidate::all();

        // Check if voter has already voted
        $hasVoted = Vote::where('voter_email', $email)->exists();

        return view('vote.index', compact('candidates', 'hasVoted'));
    }

    /**
     * Handle vote submission
     */
    public function store(Request $request)
    {
        if (!Session::has('voter_email')) {
            return redirect()->route('vote.login')->with('error', 'Please log in first.');
        }

        $email = Session::get('voter_email');

        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
        ]);

        // Prevent duplicate voting
        if (Vote::where('voter_email', $email)->exists()) {
            return redirect()->back()->with('error', 'You have already voted.');
        }

        // Record vote
        Vote::create([
            'voter_email' => $email,
            'candidate_id' => $request->candidate_id,
        ]);

        Candidate::where('id', $request->candidate_id)->increment('votes');
        $msg="Your vote has been successfully sumbited";
        $sub="Vote submit";
        echo "$email,$msg,$sub";
        Mail::to($email)->send(new VoteMail($sub,$msg));
        return redirect()->back()->with('success', 'Your vote has been recorded!');
    }

    /**
     * Handle voter logout
     */
    public function logout()
    {
        Session::forget('voter_email');
        Session::save();

        return redirect()->route('vote.login')->with('success', 'You have been logged out.');
    }
}
