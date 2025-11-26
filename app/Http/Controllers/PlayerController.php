<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    // Formulaire pour ajouter un joueur à une équipe
    public function create(Team $team)
    {
        $teams = Team::all();
        // On passe uniquement l'équipe ciblée à la vue
        return view('players.create', compact('teams'));
    }

    // Liste de tous les joueurs avec leurs équipes
    public function index()
    {
        $players = Player::with('team')->get();
        return view('players.index', compact('players'));
    }

    // Enregistrer un nouveau joueur lié à une équipe
    public function store(Request $request, Team $team)
    {
        $validated = $request->validate([
            // Pas besoin de team_id ici, on utilise $team injecté
            'team_id' => 'required|exists:teams,id',
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:100',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);


        // Gestion du fichier photo
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('players', 'public');
        }

        Player::create($validated);
        return redirect()->route('players.index')->with('success', 'Joueur ajouté avec succès.');

    
    }

    // Afficher le formulaire d'édition d'un joueur
    public function edit(Player $player)
    {
        // On peut passer le joueur et son équipe à la vue si besoin
        $team = $player->team;
        return view('players.edit', compact('player', 'team'));
    }

    // Mettre à jour un joueur existant
    public function update(Request $request, Player $player)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:100',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $player->name = $validated['name'];
        $player->position = $validated['position'] ?? null;

        if ($request->hasFile('photo')) {
            // Stockage de la nouvelle photo
            $photoPath = $request->file('photo')->store('players', 'public');
            $player->photo = $photoPath;
        }

        $player->save();

        return redirect()->route('teams.show', $player->team_id)->with('success', 'Joueur mis à jour avec succès.');
    }

    // Supprimer un joueur
    public function destroy(Player $player)
    {
        $teamId = $player->team_id;
        $player->delete();

        return redirect()->route('teams.show', $teamId)->with('success', 'Joueur supprimé avec succès.');
    }
}
