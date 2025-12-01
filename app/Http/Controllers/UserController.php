<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    use HasFactory;
    public function index()
    {
        $user = auth()->user();
        return view('', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users,email,' . $id,
            'noreg' => 'nullable|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'role_id' => 'nullable|integer',
            'divisi' => 'nullable|string|max:255',
            'departemen' => 'nullable|string|max:255',
            'seksi' => 'nullable|string|max:255',
            'grp' => 'nullable|string|max:255',
            'shift' => 'nullable|string|max:255',
            'line' => 'nullable|string|max:255',
        ]);

        User::find($id)->update($validated);
        return redirect()->route('')->with('success', 'Berhasil mengupdate user');
    }

    public function destroy($id)
    {
        User::find($id)->delete();
        return redirect()->route('')->with('success', 'Berhasil menghapus user');
    }

    public function addlisting()
    {
        $user = User::all();
        return view('', compact('user'));
    }

    public function listingsave(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users',
            'noreg' => 'nullable|string|max:255',
            'jabatan' => 'required|string|max:255',
            'role_id' => 'nullable|integer',
            'divisi' => 'nullable|string|max:255',
            'departemen' => 'nullable|string|max:255',
            'seksi' => 'nullable|string|max:255',
            'grp' => 'nullable|string|max:255',
            'shift' => 'nullable|string|max:255',
            'line' => 'nullable|string|max:255',
        ]);

        User::create($request->all());
        return redirect()->route('')->with('success', 'Berhasil menambahkan user');
    }
}
