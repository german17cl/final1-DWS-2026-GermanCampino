<?php

namespace App\Http\Controllers;


use App\Models\Championship;
use Illuminate\Http\Request;
use App\Models\Team;


class ChampionshipController extends Controller
{   

    public function index(Request $request){

        $championships = Championship::latest()->take(3)->get();

       


        $query = Championship::with('teams');

        if($request->filled('search')){
            $search = $request->search;

            $query->where(function ($q) use ($search){
                $q->where('name', 'like', "%$search%")
                ->orWhere('city', 'like', "%$search%");
            });
        }
        $searchName = $request->searchName;

         if($request->filled('searchName')){
            $search = $request->search;

            $query->where(function ($q) use ($searchName){
                $q->where('name', 'like', "%$searchName%")
                ->orWhere('city', 'like', "%$searchName%");
                
            });
        }


    
        if ($request->filled('sport')) {
            $query->whereHas('championships', function ($q) use ($request) {
                $q->where('championships.sport', $request->sport);
            });
        }


        $championships = $query->paginate(20)->appends($request->all());

        return view('championship.index', compact('championships'));
    }

     public function destroy(Championship $championship)
    {
        $championship->teams()->detach();
        $championship->delete();

        return redirect()->route('championship.index')
            ->with('success', 'Campeonato eliminado correctamente');
    }


    public function show(Championship $championship)
    {


        

        return view('championship.show', compact('championship'));
    }
    
      public function create()
    {
        
         

        return view('championship.create');
    }

}