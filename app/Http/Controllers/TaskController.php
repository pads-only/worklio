<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Team $team, Project $project)
    {
        $tasks = Task::with('project')->latest()->get();
        return view('team.task.index', compact(['team', 'project', 'tasks']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Team $team, Project $project)
    {
        // Gate::authorize('create');
        Gate::authorize('create', Task::class);

        return view('team.task.create', compact(['team', 'project']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request, Team $team, Project $project)
    {
        //guard here only owner and authenticated can create task
        Gate::authorize('create', Task::class);

        Task::create([
            'project_id' => $project->id,
            'user_id' => Auth::id(),
            'name' => $request->name,
            'slug' => str()->slug($request->name) . '-' . str()->random(5),
            'description' => $request->description,
            'assigned_to' => $request->assigned_to,
            'due_date' => $request->due_date,
        ]);

        return redirect()->route('project.show', compact(['team', 'project']))->with('success', 'New task has been created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Team $team, Project $project)
    {

        $task = Task::where('id', $request->task_id)->first();

        Gate::authorize('update', $task);

        $task->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
            'due_date' => $request->due_date,
        ]);

        return redirect()->back()->with('success', 'Task status has been updated!');
    }

    public function updateTodo(UpdateTaskRequest $request, Team $team, Project $project, Task $task)
    {
        $task->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Task status has been updated!');
    }

    public function updateInProgress(UpdateTaskRequest $request, Team $team, Project $project, Task $task)
    {
        $task->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Task status has been updated!');
    }

    public function updateDone(UpdateTaskRequest $request, Team $team, Project $project, Task $task)
    {
        $task->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Task status has been updated!');
    }

    public function updateAssign(UpdateTaskRequest $request, Team $team, Project $project)
    {
        $task = Task::where('id', $request->task_id)->first();

        $task->update(['assigned_to' => $request->assigned_to]);

        return redirect()->back()->with('success', 'Task has been assigned!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        Gate::authorize('delete', Task::class);

        $task = Task::where('id', request()->task_id)->first();

        $task->delete();

        return redirect()->back()->with('warning', 'Task has been deleted!');
    }
}
