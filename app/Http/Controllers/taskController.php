<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Quote;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class taskController extends Controller
{

    public function __construct(){
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //filter par l'utilisateur
        $query = Task::where('user_id' , Auth::id())->with('category');

        // filled : verifier que la requette contient le mot cle seach et que ce mot a une valeur
        if($request->filled('search')){
            $search = $request->search;
            $query->where(function ($q) use ($search){
                $q->where('title' , 'LIKE' , "%{$search}%")
                  ->orwhere('description' , 'LIKE' , "%{$search}%") ;
            }
            );

        }
        if($request->filled('priority')){
            $query->where('priority' , $request->priority);
        }

        if($request->filled('categorie')){
            $query->where('category_id' , $request->categorie);
        }

        if($request->filled('status')){
            if($request->status === 'completed'){
                $query->where('is_completed' , true);
            }
            elseif($request->status === 'pending'){
                $query->where('is_completed' , false);
            }
        }

        $sortBy = $request->sort_by ?? 'created_at';
        $sortOrder = $request->sort_order ?? 'desc';
        $query->orderBy($sortBy,$sortOrder);

        $tasks = $query->paginate(10)->appends(request()->query());
        $quote = $this->getDailyQuote();
        $categories = Category::all();
        return view('tasks.index' , compact('tasks' ,'quote' , 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('tasks.create' , compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:Basse,Moyenne,Important',
            'due_date' => 'nullable|date|after:today',
            'category_id' => 'nullable|exists:categories,id' 
        ]);

        // ajouter l'id de l'utilisateur connecter

        $validated['user_id'] = Auth::id();
        Task::create($validated);
        return redirect()->route('tasks.index')
                         ->with('success' , 'Tache creee avec success');   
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
    public function edit(Task  $task)
    {
        //verification explicite
        if($task->user_id !== Auth::id()){
            abort(403 , 'vous n\'etes pas autoriser a modifier cette tache');
        }
        $categories = Category::all();
        return view('tasks.edit' , compact('task' , 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
         if($task->user_id !== Auth::id()){
            abort(403 , 'vous n\'etes pas autoriser a modifier cette tache');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:Basse,Moyenne,Important',
            'due_date' => 'nullable|date|after:today',
            'category_id' => 'nullable|exists:categories,id' 
        ]);

        $task->update($validated);
        return redirect()->route('tasks.index')
                         ->with('success' , 'Tache misea jour');  


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
         if($task->user_id !== Auth::id()){
            abort(403 , 'vous n\'etes pas autoriser a modifier cette tache');
        }
        $task->delete();

        return redirect()->route('tasks.index')
                         ->with('success' , 'Tache supprimee');  

    }

    public function toggleCompleted(Task $task){
         if($task->user_id !== Auth::id()){
            abort(403 , 'vous n\'etes pas autoriser a modifier cette tache');
        }

        $task->is_completed = !$task->is_completed;
        $task->save();

        $status = $task->is_completed ? 'terminee' : 'reouverte';

        return redirect()->route('tasks.index')
                         ->with('success' ,"Tache {$status}");  
    }

    // public function exportPdf(){
    //     // Seulement les taches de l'utilisateur connecte
    //     $contacts = Task::where('user_id', Auth::id())
    //                     ->with('categorie')
    //                     ->orderBy('created_at' , 'desc')
    //                     ->get();
    //                     $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('contacts.export-pdf', compact('contacts'));
                        
    //                     //$pdf->setPaper([0,0,255.12,155.91]) //  90mm x 55mm en points
                    
    //                     return $pdf->download('liste-des-taches.pdf');
    // }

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