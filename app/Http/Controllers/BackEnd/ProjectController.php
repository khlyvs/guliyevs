<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Requests\ProjectRequest;
use App\Models\Categories;
use App\Models\Projects;
use Illuminate\Http\Request;


class ProjectController
{

    public function projects(){

       return  Projects::with("category")->orderBy("id","desc")->get();

    }
    public function categories(){
        return Categories::all();
    }

    public function projectspage()
    {
        $projects   = $this->projects();
        $categories = $this->categories();

        return view('backend.pages.projects', compact('projects', 'categories'));
    }


 public function insert(ProjectRequest $request)
{

    $validated = $request->validated();


  /** @var \Illuminate\Http\Request|\App\Http\Requests\ProjectRequest $request */

  if ($request->hasFile('img')) {
    $file = $request->file('img');


    $extension = $file->getClientOriginalExtension();


    $fileName = 'project_' . now()->format('Y_m_d_His') . '.' . $extension;


    $path = $file->storeAs('project', $fileName, 'public');


    $validated['img'] = $path;
}


    Projects::create($validated);


    return redirect()
        ->route('back-projects')
        ->with('success', 'Layihə uğurla əlavə edildi!');
}

  public function delete($id){
    $project = Projects::findOrfail($id);
    if ($project->img && file_exists(public_path('project/' . $project->img))) {
    unlink(public_path('project/' . $project->img));
    }

    $project->delete();
   return redirect()->back()->with('success','silindi');
  }




}
