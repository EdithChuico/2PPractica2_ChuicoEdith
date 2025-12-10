<?php
namespace App\Http\Controllers;
use App\Models\Task;
use Illuminate\Http\Request;
class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }
    public function create()
    {
        return view('tasks.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|min:3',
            'due_date' => 'nullable|date',
        ]);
        $data = $request->all();
        $data['is_done'] = $request->has('is_done');
        Task::create($data);
        return redirect()->route('tasks.index')->with('success', '¡Tarea creada!');
    }
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|string|min:3',
            'due_date' => 'nullable|date',
        ]);
        $data = $request->all();
        $data['is_done'] = $request->has('is_done');
        $task->update($data);
        return redirect()->route('tasks.index')->with('success', '¡Tarea actualizada!');
    }
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tarea eliminada.');
    }
}