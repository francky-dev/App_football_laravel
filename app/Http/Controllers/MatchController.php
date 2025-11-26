<?php

namespace App\Http\Controllers;

use App\Models\FootballMatch;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    /**
     * Affiche la liste des matchs.
     */
    public function index()
    {
        $matches = FootballMatch::all();
        return view('matches.index', compact('matches'));
    }

    /**
     * Affiche le formulaire de création d’un nouveau match.
     */
    public function create()
    {
        return view('matches.create');
    }

    /**
     * Enregistre un nouveau match dans la base de données.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'team_a' => 'required|string|max:255',
            'team_b' => 'required|string|max:255',
            'match_date' => 'required|date',
            'location' => 'nullable|string|max:255',
        ]);

        FootballMatch::create($validated);

        return redirect()->route('matches.index')->with('success', 'Match ajouté avec succès.');
    }

    /**
     * Affiche le formulaire d’édition d’un match.
     */
    public function edit(FootballMatch $match)
    {
        return view('matches.edit', compact('match'));
    }

    /**
     * Met à jour un match existant.
     */
    public function update(Request $request, FootballMatch $match)
    {
        $validated = $request->validate([
            'team_a' => 'required|string|max:255',
            'team_b' => 'required|string|max:255',
            'match_date' => 'required|date',
            'location' => 'nullable|string|max:255',
        ]);

        $match->update($validated);

        return redirect()->route('matches.index')->with('success', 'Match mis à jour avec succès.');
    }

    /**
     * Supprime un match.
     */
    public function destroy(FootballMatch $match)
    {
        $match->delete();

        return redirect()->route('matches.index')->with('success', 'Match supprimé avec succès.');
    }
}
