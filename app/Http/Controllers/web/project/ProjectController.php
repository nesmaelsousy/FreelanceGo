<?php

namespace App\Http\Controllers\web\project;

use App\Models\Notification;
use App\Models\Project;
use App\Models\Proposal;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    // project owner to web -- web 

    public function index(Request $request)
    {
        $guard = $request->route('guard');

        $user = auth()->guard($guard)->user();
        $projects =  Project::latest()->get();

        return view('web.projects.project', compact('projects', 'guard', 'user'));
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
    public function storeProjects(Request $request)
    {
        $request->validate([
            'title'    => 'required',
            'budget'   => 'required',
            'duration' => 'required',
            'desc'     => 'required',
            'deadline' => 'required'
        ]);

        Project::create([
            'title'    => $request->title,
            'user_id' => auth()->guard('web')->user()->id,
            'budget'   => $request->budget,
            'duration' => $request->duration,
            'description' => $request->desc,
            'deadline' => $request->deadline
        ]);

        return redirect()->route('web.MyProject')->with('success', 'Project created successfully');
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
    public function UpdateProject(Request $request, $id)
    {
        $request->validate([
            'title'    => 'required',
            'budget'   => 'required',
            'duration' => 'required',
            'desc'     => 'required',
            'deadline' => 'required'
        ]);
        $project = Project::findOrFail($id);

        $project->update([
            'title'    => $request->title,
            'budget'   => $request->budget,
            'duration' => $request->duration,
            'description' => $request->desc,
            'deadline' => $request->deadline,
        ]);
        return redirect()->route('web.MyProject')->with('success', 'updated is successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function deleteProject(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        return redirect()->route('web.MyProject')->with('success', 'تم الحذف المشروع ');
    }


    public function projectDetails(Request $request, $id)
    {
        $guard = $request->route('guard');
        //$project = Project::findOrFail($id);
        $project = Project::query()->where('id', $id)->with('proposals.freelancer')->first();
        $countEdits = (new Proposal)->getExperienceOptions();
        return view('site.offers', compact('project', 'countEdits', 'guard'));
    }
    public function IndexNotification(Request $request) {
        $guard = $request->route('guard');
        $notifications = Notification::latest();
       return view('web.notifications.notification', compact('guard', 'notifications'));
    }
}
