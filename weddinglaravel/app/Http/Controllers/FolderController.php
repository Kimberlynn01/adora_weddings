<?php

namespace App\Http\Controllers;

use App\Models\FolderModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FolderController extends Controller
{
    public function index()
    {
        return view('dashboard.folder.read');
    }

    public function create()
    {
        return view('dashboard.folder.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ],[
            'name.required' => 'Nama Harus diInput.'
        ]);


        FolderModel::create([
            'user_id' => auth()->user()->id,
            'name' => $request->name,
        ]);

        return redirect()->route('manage.folder.index')->with('success', 'Folder berhasil ditambahkan.');
    }

    public function edit(){

    }

    public function update(Request $request, FolderModel $folder)
    {
        $request->validate([
            'name' => 'required',
            'user_id' => 'required|exists:users,id',
            'visibility' => ['required', Rule::in(['public', 'private'])],
        ],[
            'name.required' => 'Nama Harus diInput.',
            'user_id.required' => 'User ID harus diisi.',
            'user_id.exists' => 'User ID tidak valid.',
            'visibility.required' => 'Visibility harus diisi.',
            'visibility.in' => 'Visibility harus bernilai public atau private.',
        ]);


       $folder->update([
                    'name' => $request->name,
                    'user_id' => $request->user_id,
                    'visibility' => $request->visibility,
        ]);
        return redirect()->route('manage.folder.index')->with('success', 'Folder berhasil diupdate.');

    }


    public function destroy(FolderModel $folder)
    {

        $deleted = $folder->delete();

        // Memeriksa nilai boolean yang dikembalikan oleh delete()
        if ($deleted) {
            return redirect()->route('manage.folder.index')->with('success', 'Folder berhasil dihapus.');
        } else {
            // Blok ini jarang dieksekusi, kecuali ada error database/constraint.
            return redirect()->route('manage.folder.index')->with('error', 'Gagal menghapus folder.');
        }
    }
}
