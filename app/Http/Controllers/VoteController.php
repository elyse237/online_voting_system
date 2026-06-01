<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Vote;
use App\Models\Voter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VoteController extends Controller
{
    public function index(): View
    {
        $votes = Vote::with(['voter', 'candidate', 'election', 'position'])->latest()->paginate(10);

        return view('votes.index', compact('votes'));
    }

    public function create(): View
    {
        $voters = Voter::whereDoesntHave('vote')->get();
        $candidates = Candidate::with('position')->get();
        $elections = Election::where('status', 'active')->get();

        return view('votes.create', compact('voters', 'candidates', 'elections'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'voter_id' => ['required', 'exists:voters,id', 'unique:votes,voter_id'],
            'candidate_id' => ['required', 'exists:candidates,id'],
            'election_id' => ['nullable', 'exists:elections,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
        ]);

        $validated['ip_address'] = $request->ip();
        $validated['user_agent'] = $request->userAgent();

        Vote::create($validated);

        Voter::where('id', $validated['voter_id'])->update(['has_voted' => true]);

        return to_route('votes.index')->with('status', 'Vote cast successfully.');
    }

    public function show(Vote $vote): View
    {
        $vote->load(['voter', 'candidate', 'election', 'position']);

        return view('votes.show', compact('vote'));
    }

    public function destroy(Vote $vote): RedirectResponse
    {
        Voter::where('id', $vote->voter_id)->update(['has_voted' => false]);
        $vote->delete();

        return to_route('votes.index')->with('status', 'Vote removed successfully.');
    }
}
