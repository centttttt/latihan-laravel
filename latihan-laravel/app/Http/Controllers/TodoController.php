<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::all();
        return view('todos.index', compact('todos'));
    }

    public function create()
    {
        return view('todos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'done' => 'boolean',
        ]);

        $todo = new Todo();
        $todo->title = $request->title;
        $todo->description = $request->description;
        $todo->done = $request->has('done');

        if ($todo->done) {
            $todo->completed_at = now(); // ✔ Sama dengan update()
        }

        $todo->save();

        return redirect('/todos');
    }

    public function update(Request $request, Todo $todo)
    {
        $todo->done = $request->has('is_done') ? 1 : 0;

        if ($todo->done) {
            $todo->completed_at = now();
        } else {
            $todo->completed_at = null;
        }

        $todo->save();

        return redirect()->route('todos.index')->with('success', 'Status ToDo berhasil diperbarui!');
    }
    public function destroy(Todo $todo)
{
    $todo->delete();

    return redirect()->route('todos.index')->with('success', 'ToDo berhasil dihapus!');
}

}
