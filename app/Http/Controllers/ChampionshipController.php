<?php

namespace App\Http\Controllers;


use App\Models\Championship;
use Illuminate\Http\Request;
use App\Models\Teams;


class ChampionshipController extends Controller
{   

    public function index(Request $request){

        $championships = Championship::latest()->take(3)->get();

        $query = Championship::with('teams');

        $championships = $query->paginate(20)->appends($request->all());

        return view('championship.index', compact('championships'));
    }

}