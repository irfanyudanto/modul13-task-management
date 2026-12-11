<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Menampilkan semua task
    public function index()
    {
        $tasks = Task::all();

        return view('tasks.index', compact('tasks'));
    }

    // Menyimpan task baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Task::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return redirect('/')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $task = Task::findOrFail($id);

        return view('tasks.edit', compact('task'));
    }

    // Memperbarui task
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,completed',
        ]);

        $task = Task::findOrFail($id);

        $task->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect('/')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    // Menghapus task
    public function delete($id)
    {
        $task = Task::findOrFail($id);

        $task->delete();

        return redirect('/')
            ->with('success', 'Tugas berhasil dihapus.');
    }
}
