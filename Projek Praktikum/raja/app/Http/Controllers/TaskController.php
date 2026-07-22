<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <- Wajib ditambah agar fungsi hapus gambar lama tidak error!

class TaskController extends Controller
{
    // Menampilkan semua data di dashboard
    public function index()
    {
        $tasks = Task::latest()->get();
        $total_data = Task::count();
        return view('dashboard', compact('tasks', 'total_data'));
    }

    // 1. Bagian Fungsi store
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tugas'  => 'required|string|max:255',
            'mata_kuliah' => 'required|string|max:255',
            'status'      => 'required|string',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp', 
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('uploads', 'public');
            $validated['gambar'] = $path;
        }

        Task::create($validated);

        return redirect()->back()->with('success', 'Data dan Gambar berhasil ditambahkan!');
    }

    // 2. Bagian Fungsi update
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_tugas'  => 'required|string|max:255',
            'mata_kuliah' => 'required|string|max:255',
            'status'      => 'required|string',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp', 
        ]);

        $task = Task::findOrFail($id);

        if ($request->hasFile('gambar')) {
            if ($task->gambar) {
                Storage::disk('public')->delete($task->gambar);
            }
            $path = $request->file('gambar')->store('uploads', 'public');
            $validated['gambar'] = $path;
        }

        $task->update($validated);

        return redirect()->back()->with('success', 'Data dan Gambar berhasil diperbarui!');
    }

    // 3. Bagian Fungsi destroy (Hapus)
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        
        if ($task->gambar) {
            Storage::disk('public')->delete($task->gambar);
        }
        
        $task->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
} // <- Kurung kurawal penutup kelas yang tadi hilang