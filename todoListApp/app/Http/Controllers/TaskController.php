<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index() {
        $tasks = Auth::user()->tasks()->orderBy('created_at', 'desc')->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create() {
        return view('tasks.createTask');
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        Auth::user()->tasks()->create([
            'title' => $request->title
        ]);
        return redirect()->route('tasks.index');
    }

    public function update(Request $request, Task $task) {
        $task->completed = !$task->completed;
        $task->save();
        return redirect()->back();
    }

    public function destroy(Task $task) {
        $task->delete();
        return redirect()->back();
    }
}
