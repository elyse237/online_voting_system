<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Voter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VoterController extends Controller
{
    public function index(): View
    {
        $voters = Voter::with(['election', 'vote'])->latest()->paginate(10);

        return view('voters.index', compact('voters'));
    }

    public function create(): View
    {
        $elections = Election::where('status', 'active')->get();

        return view('voters.create', compact('elections'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'national_id' => ['required', 'string', 'max:20', 'unique:voters'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'election_id' => ['nullable', 'exists:elections,id'],
        ]);

        Voter::create($validated);

        return to_route('voters.index')->with('status', 'Voter registered successfully.');
    }

    public function show(Voter $voter): View
    {
        $voter->load(['vote.candidate', 'election']);

        return view('voters.show', compact('voter'));
    }

    public function edit(Voter $voter): View
    {
        $elections = Election::where('status', 'active')->get();

        return view('voters.edit', compact('voter', 'elections'));
    }

    public function update(Request $request, Voter $voter): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'national_id' => ['required', 'string', 'max:20', 'unique:voters,national_id,'.$voter->id],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'election_id' => ['nullable', 'exists:elections,id'],
        ]);

        $voter->update($validated);

        return to_route('voters.index')->with('status', 'Voter updated successfully.');
    }

    public function destroy(Voter $voter): RedirectResponse
    {
        $voter->delete();

        return to_route('voters.index')->with('status', 'Voter deleted successfully.');
    }
}
