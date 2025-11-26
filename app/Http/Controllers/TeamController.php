<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    // Afficher toutes les équipes (page publique ou privée)
    public function index()
    {
        $teams = Team::all();
        return view('teams.index', compact('teams'));
    }

    // Afficher le formulaire de création d'une équipe
    public function create()
    {
        return view('teams.create');
    }

    // Enregistrer une nouvelle équipe
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $logoName = null;

        if ($request->hasFile('logo')) {
            $logoName = $request->file('logo')->getClientOriginalName();
            $request->file('logo')->move(public_path('img'), $logoName);
        }

        Team::create([
            'name' => $request->name,
            'description' => $request->description,
            'logo' => $logoName,
        ]);

        return redirect()->route('teams.index')->with('success', 'Équipe ajoutée avec succès.');
    }

    // Afficher une seule équipe
    public function show($id)
    {
        $team = Team::findOrFail($id);
        return view('teams.show', compact('team'));
    }

    // Afficher le formulaire de modification
    public function edit($id)
    {
        $team = Team::findOrFail($id);
        return view('teams.edit', compact('team'));
    }

    // Mettre à jour une équipe
    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $logoName = $request->file('logo')->getClientOriginalName();
            $request->file('logo')->move(public_path('img'), $logoName);
            $team->logo = $logoName;
        }

        $team->name = $request->name;
        $team->description = $request->description;
        $team->save();

        return redirect()->route('teams.index')->with('success', 'Équipe mise à jour avec succès.');
    }

    // Supprimer une équipe
    public function destroy($id)
    {
        $team = Team::findOrFail($id);

        // Supprimer le logo s'il existe
        if ($team->logo && file_exists(public_path('img/' . $team->logo))) {
            unlink(public_path('img/' . $team->logo));
        }

        $team->delete();

        return redirect()->route('teams.index')->with('success', 'Équipe supprimée avec succès.');
    }
}
