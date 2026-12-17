<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreideaRequest;
use App\Http\Requests\UpdateideaRequest;
use App\Models\Idea;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Actions\CreateIdea;
use App\Actions\UpdateIdea;
use Illuminate\Support\Facades\Gate;



class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $ideas = Auth::user()->ideas()->when($request->status, fn($query, $status) => $query->where('status', $status))->get();
        return view('ideas.index', compact('ideas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreideaRequest $request , CreateIdea $createIdea)
    {


        $createIdea->execute($request->safe()->all(), Auth::user());

        return redirect()->route('ideas.index')->with('success', 'Idea created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $idea = Idea::findOrFail($id);
        Gate::authorize('workWith', $idea);
        return view('ideas.show', compact('idea'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateideaRequest $request,$id, UpdateIdea $action)
    {

         $idea = Idea::findOrFail($id);
        Gate::authorize('workWith', $idea);
        $action->handle($request->safe()->all(), Auth::user(), $idea);
        return redirect()->route('ideas.show', $idea->id)->with('success', 'Idea updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $idea = Idea::findOrFail($id);
        $idea->delete();
        return redirect()->route('ideas.index')->with('success', 'Idea deleted successfully!');
    }
}
