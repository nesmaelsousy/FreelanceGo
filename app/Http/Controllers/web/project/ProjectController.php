<?php

namespace App\Http\Controllers\web\project;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $guard = $request->route('web');
        $projects =  Project::latest()->get();

        return view('web.projects.project', compact('projects','guard'));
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
    public function store(Request $request)
    {
      $request->validate([
    'title'    => 'required',
    'budget'   => 'required',
    'duration' => 'required',
    'desc'     => 'required',
]);

Project::create([

    'title'    => $request->title,
    'user_id'=>auth()->guard('freelancer')->user()->id,
    'budget'   => $request->budget,
    'duration' => $request->duration,
    'description'     => $request->desc,
]);

return redirect()->route('projects.index');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
