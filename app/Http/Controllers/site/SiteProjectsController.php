<?php

namespace App\Http\Controllers\site;

use App\Models\Project;
use App\Models\Proposal;
use App\Notifications\NewProposaNotification;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use SebastianBergmann\Type\Exception;
use App\Http\Controllers\Controller;

class SiteProjectsController extends Controller
{
  public function index(Request $request)
  {
    $guard = $request->route('guard');
    $user = auth()->guard($guard)->user();
    $projects = Project::filtterSearch($request->query())->get();


    return view('site.project', compact('guard', 'projects'));
  }

  function projectDetails(Request $request, $id)
  {
    $guard = $request->route('guard');
    $project = Project::query()->where('id', $id)->with('proposals.freelancer')->first();
    $countEdits = (new Proposal)->getExperienceOptions();
    return view('site.offers', compact('guard', 'project', 'countEdits'));
  }

  // functions proposal -- freelancer 
  function storeProposal(Request $request)
  {
    try {
      if ($request->hasFile('file_proposal')) {
        $imageName = 'freelanceGo_' . time() . '_' . rand() . $request->file('file_proposal')
          ->getClientOriginalExtension();
        $path = $request->file('file_proposal')->storeAs('proposal', $imageName, 'public');
      }
      $proposal = Proposal::create([
        'project_id' => $request->projectID,
        'freelancer_id' => auth()->guard('freelancer')->user()->id,
        'bid_amount' => $request->bidAmount,
        'delivery_time' => $request->bidDuration,
        'presentation_text' => $request->bidMessage,
        'count_edit' => $request->revisions,
        'fils_proposal' => $path
      ]);
      $proposal->project->user->notify( new NewProposaNotification($proposal));
      return redirect()->back();
    } catch (Exception $e) {
      return 'يوجد خطأ عاود لاحقاّ';
    }
  }
  function deleteProposal($id)
  {
    $proposal = Proposal::findOrFail($id);
    $proposal->delete();
    return redirect()->back();
  }
}
