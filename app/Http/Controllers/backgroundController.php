<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Background;

class BackgroundController extends Controller
{
    public function index()
    {
        $backgrounds = Background::orderBy('created_at')->get();

        return view('app', ['backgrounds' => $backgrounds]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:4096',
            'name'  => 'required|string|max:100',
        ]);

        $path = $request->file('image')->store('backgrounds', 'public');

        Background::create([
            'name' => $request->name,
            'path' => $path,
        ]);

        return redirect('/');
    }

    public function destroy($id)
    {
        $bg = Background::findOrFail($id);

        if ($bg->path && Storage::disk('public')->exists($bg->path)) {
            Storage::disk('public')->delete($bg->path);
        }

        $bg->delete();

        return redirect('/');
    }
}
