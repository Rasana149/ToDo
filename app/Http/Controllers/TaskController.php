<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index() 
    {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        Task::create([
            'title' => $request->title
        ]);
        return back();
    }

    public function update(Task $task) 
    {
        $task->is_completed = !$task->is_completed;
        $task->save();
        return back();
    }

    public function destroy(Task $task) 
    {
        $task->delete();
        return back();
    }

    public function trash()
    {
    $tasks = Task::onlyTrashed()->get();
    return view('tasks.trash', compact('tasks'));
    }

    public function restore($id)
    {
    Task::withTrashed()->where('id', $id)->restore();
    return redirect()->back()->with('success', 'Task restored successfully!');
    }

    public function forceDelete($id)
    {
    Task::withTrashed()->where('id', $id)->forceDelete();
    return redirect()->back()->with('success', 'Task permanently deleted!');
    }

}



