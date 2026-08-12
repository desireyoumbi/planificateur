<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Quote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class meetingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //filter par utilisateur connecte
        $meetings = Meeting::where('user_id' , Auth::id())
                             ->orderBy('is_active', 'desc')
                             ->orderBy('day_of_week')
                             ->orderBy('time')
                             ->get();

                             foreach($meetings as $meeting){
                                $meeting->next_date = $meeting->next_date;
                                $meeting->days_remaining = $meeting->days_remaining;
                                $meeting->is_urgent = $meeting->is_urgent;
                             }

                             //reccupere la citationdu jour (comme dans TaskController)
                             $quote = $this->getDailyQuote();
                             return view('meetings.index' , compact('meetings' , 'quote'));
    }





    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('meetings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'day_of_week' => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi,Dimanche',
            'week_pattern' => 'required|string',
            'time' => 'required|date_format:H:i',
            'construction_amount' => 'nullable|numeric|min:0',
            'is_active' => 'boolean'

        ]);

        // ajouter l'id de l'utilisateur connecte
        $validate['user_id'] = Auth::id();
        $validate['is_active'] = $request->has('is_active');

        Meeting::create(($validate));

        return redirect()->route('meetings.index')
                         ->with('success' , 'Reunion cree avec success!');  
    }    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meeting $meeting)
    {
        //verification explicite
        if($meeting->user_id !== Auth::id()) {
            abort(403, 'vous n\'etes pas autoriser a modifier cette reunion');
        }

        return view('meetings.edit' , compact('meeting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meeting $meeting)
    {
        if($meeting->user_id !== Auth::id()){
            abort(403, 'Vous n\'ete pas autoriser a modifier cette reunion');
        }

         $validate = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'day_of_week' => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi,Dimanche',
            'week_pattern' => 'required|string',
            'time' =>  'required|date_format:H:i',
            'construction_amount'=> 'nullable|numeric|min:0',
            'is_active' => 'boolean'

        ]);

        $validate['is_active'] = $request->has('is_active');

        $meeting->update($validate);

        return redirect()->route('meetings.index')
                         ->with('success' , 'Reunion mise a jour !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meeting $meeting)
    {
        if($meeting->user_id !== Auth::id()){
            abort(403 , 'vous etes pas autoeiser a supprimer cette reunion');
        }
        $meeting->delete();

        return redirect()->route('meetings.index')
                         ->with('success' , 'Reunion supprimee !');
        
    }

    public function toggleActive(Meeting $meeting){
        if($meeting->user_id !== Auth::id()){
            abort(403 ,"vous n'etes pas autorisera modifier cette reunion");
        }

        $meeting->is_active = !$meeting->is_active;
        $meeting->save();

        $status = $meeting->is_active ? 'active': 'desactivee';

        return redirect()->route('meetings.index')
                         ->with('success' , "Reunion {$status} avec success !");
        

    }

    private function getDailyQuote(){
        $totalQuotes = Quote::count();

        if($totalQuotes === 0){
            return (object)[
                'content' => 'le travail est la mere de toute les richesses',
                'author' => 'proverbe africain'

            ];
        }

        $dayOfyear = now()->dayOfYear();
        $quoteIndex = ($dayOfyear -1) % $totalQuotes;

        return Quote::skip($quoteIndex)->first();
    }
}
