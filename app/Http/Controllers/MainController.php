<?php

namespace App\Http\Controllers;
use App\Models\Team;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index(){
        $teams = Team::all();

        return view('home', compact('teams'));
    }

    public function login(){
        return view('auth.login');
    }

    public function home()
    {
        $teams = Team::all();
        return view('home', compact('teams'));
    }

    public function showTeam($id)
    {
        $team = Team::with('players')->findOrFail($id);
        return view('teams.show', compact('team'));
    }

}
