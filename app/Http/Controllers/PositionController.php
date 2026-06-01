<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Position;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PositionController extends Controller
{
    public function index(): View
    {
        $positions = Position::with(['election', 'candidates'])->withCount('candidates')->latest()->paginate(10);

        return view('positions.index', compact('positions'));
    }

    public function create(): View
    {
        $elections = Election::all();

        return view('positions.create', compact('elections'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'election_id' => ['required', 'exists:elections,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'max_votes' => ['required', 'integer', 'min:1', 'max:10'],
            'order' => ['required', 'integer', 'min:0'],
        ]);

        Position::create($validated);

        return to_route('positions.index')->with('status', 'Position created successfully.');
    }

    public function show(Position $position): View
    {
        $position->load(['election', 'candidates' => function ($q) {
            $q->withCount('votes');
        }]);

        return view('positions.show', compact('position'));
    }

    public function edit(Position $position): View
    {
        $elections = Election::all();

        return view('positions.edit', compact('position', 'elections'));
    }

    public function update(Request $request, Position $position): RedirectResponse
    {
        $validated = $request->validate([
            'election_id' => ['required', 'exists:elections,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'max_votes' => ['required', 'integer', 'min:1', 'max:10'],
            'order' => ['required', 'integer', 'min:0'],
        ]);

        $position->update($validated);

        return to_route('positions.index')->with('status', 'Position updated successfully.');
    }

    public function destroy(Position $position): RedirectResponse
    {
        $position->delete();

        return to_route('positions.index')->with('status', 'Position deleted successfully.');
    }
}
