<?php

namespace App\Http\Controllers;

use App\Models\Priority_level;
use App\Http\Requests\StorePriority_levelRequest;
use App\Http\Requests\UpdatePriority_levelRequest;

class PriorityLevelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $priority_levels = Priority_level::all();
        return view('Priority_levels.index', compact('priority_levels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Priority_levels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePriority_levelRequest $request)
    {
        Priority_level::create([
            'Name'=> $request->Name,
        ]);
        return redirect()->route('priority_levels.index')->with('success', 'Priority level created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Priority_level $priority_level)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Priority_level $priority_level)
    {
        return view('Priority_levels.edit', compact('priority_level'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePriority_levelRequest $request, Priority_level $priority_level)
    {
        $priority_level->update([
            'Name'=> $request->Name,
        ]);
        return redirect()->route('priority_levels.index')->with('success', 'Priority level updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Priority_level $priority_level)
    {
        $priority_level->delete();
        return redirect()->route('priority_levels.index')->with('success', 'Priority level deleted successfully.');
    }
}
