<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CandidateController extends Controller
{
    public function index(): View
    {
        $candidates = Candidate::with(['election', 'position'])->withCount('votes')->latest()->paginate(10);

        return view('candidates.index', compact('candidates'));
    }

    public function create(): View
    {
        $elections = Election::where('status', 'active')->get();
        $positions = Position::all();

        return view('candidates.create', compact('elections', 'positions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'party' => ['nullable', 'string', 'max:255'],
            'biography' => ['nullable', 'string'],
            'election_id' => ['nullable', 'exists:elections,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
        ]);

        Candidate::create($validated);

        return to_route('candidates.index')->with('status', 'Candidate created successfully.');
    }

    public function show(Candidate $candidate): View
    {
        $candidate->load(['election', 'position', 'votes.voter']);

        return view('candidates.show', compact('candidate'));
    }

    public function edit(Candidate $candidate): View
    {
        $elections = Election::where('status', 'active')->get();
        $positions = Position::all();

        return view('candidates.edit', compact('candidate', 'elections', 'positions'));
    }

    public function update(Request $request, Candidate $candidate): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'party' => ['nullable', 'string', 'max:255'],
            'biography' => ['nullable', 'string'],
            'election_id' => ['nullable', 'exists:elections,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
        ]);

        $candidate->update($validated);

        return to_route('candidates.index')->with('status', 'Candidate updated successfully.');
    }

    public function destroy(Candidate $candidate): RedirectResponse
    {
        $candidate->delete();

        return to_route('candidates.index')->with('status', 'Candidate deleted successfully.');
    }
}
