<?php
namespace App\Http\Controllers;

use App\Models\LiteraryWork;
use Illuminate\Http\Request;

class LiteraryWorkController extends Controller
{
    public function index()
    {
        $works = LiteraryWork::orderBy('created_at', 'desc')->get();
        return view('karya.index', compact('works'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'pengarang' => 'nullable|string|max:100',
            'tahun_terbit' => 'nullable|integer|min:1000|max:' . (date('Y') + 1),
            'kategori' => 'nullable|string|max:100',
            'ringkasan' => 'nullable|string'
        ]);

        LiteraryWork::create($validated);

        return redirect()->route('karya.index')->with('success', 'Karya berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $work = LiteraryWork::findOrFail($id);
        $work->delete();

        return redirect()->route('karya.index')->with('success', 'Karya berhasil dihapus!');
    }
}