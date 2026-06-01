<?php

namespace App\Http\Controllers;

use App\Models\Election;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ElectionController extends Controller
{
    public function index(): View
    {
        $elections = Election::withCount(['candidates', 'voters', 'votes'])->latest()->paginate(10);

        return view('elections.index', compact('elections'));
    }

    public function create(): View
    {
        return view('elections.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'status' => ['required', 'in:draft,active,completed'],
        ]);

        Election::create($validated);

        return to_route('elections.index')->with('status', 'Election created successfully.');
    }

    public function show(Election $election): View
    {
        $election->load(['positions', 'candidates' => function ($q) {
            $q->withCount('votes');
        }, 'voters']);

        return view('elections.show', compact('election'));
    }

    public function edit(Election $election): View
    {
        return view('elections.edit', compact('election'));
    }

    public function update(Request $request, Election $election): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'status' => ['required', 'in:draft,active,completed'],
        ]);

        $election->update($validated);

        return to_route('elections.index')->with('status', 'Election updated successfully.');
    }

    public function destroy(Election $election): RedirectResponse
    {
        $election->delete();

        return to_route('elections.index')->with('status', 'Election deleted successfully.');
    }
}
