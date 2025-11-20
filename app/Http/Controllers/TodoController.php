<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('todos.index', compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $validated['image'] = $imagePath;
        }

        Todo::create($validated);

        return redirect()->route('todos.index')
            ->with('success', 'Todo สร้างสำเร็จแล้ว!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        return view('todos.show', compact('todo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'completed' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($todo->image) {
                Storage::disk('public')->delete($todo->image);
            }
            $imagePath = $request->file('image')->store('images', 'public');
            $validated['image'] = $imagePath;
        }

        $todo->update($validated);

        return redirect()->route('todos.index')
            ->with('success', 'Todo อัพเดทสำเร็จแล้ว!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        if ($todo->image) {
            Storage::disk('public')->delete($todo->image);
        }
        
        $todo->delete();

        return redirect()->route('todos.index')
            ->with('success', 'Todo ถูกลบเรียบร้อยแล้ว!');
    }

    /**
     * Toggle the completed status of a todo.
     */
    public function toggleComplete(Todo $todo)
    {
        $todo->update(['completed' => !$todo->completed]);

        return redirect()->route('todos.index')
            ->with('success', 'สถานะ Todo อัพเดทแล้ว!');
    }
}
