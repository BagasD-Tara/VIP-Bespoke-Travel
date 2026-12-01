<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $programs = Program::orderBy('id', 'asc')->get();

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Daftar program ekspedisi berhasil diambil.',
                'total' => $programs->count(),
                'data' => $programs
            ], 200);
        }

        return view('programs.index', compact('programs'));
    }

    public function create()
    {
        return view('programs.create');
    }

    public function store(Request $request)
    {
        // Keep raw JSON API callers from Week 10-11 compatible while enforcing image upload on web and multipart forms.
        $isJsonApiRequest = $request->is('api/*') && $request->isJson();
        $imageRule = $isJsonApiRequest ? 'nullable|image|max:2048' : 'required|image|max:2048';

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'image' => $imageRule,
        ], [
            'nama.required' => 'Nama program wajib diisi.',
            'nama.max' => 'Nama program maksimal 100 karakter.',
            'deskripsi.required' => 'Deskripsi program wajib diisi.',
            'image.required' => 'Gambar program wajib diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar (JPG, PNG, WEBP, atau GIF).',
            'image.max' => 'Ukuran file gambar maksimal 2048 KB (2 MB).',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('programs', 'public');
        }

        $program = Program::create([
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'],
            'image' => $path,
        ]);

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Program ekspedisi baru berhasil ditambahkan.',
                'data' => $program
            ], 201);
        }

        return redirect()->route('programs.index')->with('success', 'Program ekspedisi baru dan gambar berhasil disimpan.');
    }

    public function show(Request $request, string $id)
    {
        $program = Program::find($id);

        if (!$program) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Program ekspedisi dengan ID #{$id} tidak ditemukan."
                ], 404);
            }
            abort(404, 'Program ekspedisi tidak ditemukan.');
        }

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Detail program ekspedisi berhasil diambil.',
                'data' => $program
            ], 200);
        }

        return view('programs.show', compact('program'));
    }

    public function edit(string $id)
    {
        $program = Program::findOrFail($id);
        return view('programs.edit', compact('program'));
    }

    public function update(Request $request, string $id)
    {
        $program = Program::find($id);

        if (!$program) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Program ekspedisi dengan ID #{$id} tidak ditemukan."
                ], 404);
            }
            abort(404, 'Program ekspedisi tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ], [
            'nama.required' => 'Nama program wajib diisi.',
            'nama.max' => 'Nama program maksimal 100 karakter.',
            'deskripsi.required' => 'Deskripsi program wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar (JPG, PNG, WEBP, atau GIF).',
            'image.max' => 'Ukuran file gambar maksimal 2048 KB (2 MB).',
        ]);

        $data = [
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'],
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $newPath = $file->store('programs', 'public');

            if ($program->image && Storage::disk('public')->exists($program->image)) {
                Storage::disk('public')->delete($program->image);
            }

            $data['image'] = $newPath;
        }

        $program->update($data);

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Data program ekspedisi berhasil diperbarui.',
                'data' => $program->fresh()
            ], 200);
        }

        return redirect()->route('programs.index')->with('success', 'Data program ekspedisi berhasil diperbarui.');
    }

    public function destroy(Request $request, string $id)
    {
        $program = Program::find($id);

        if (!$program) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Program ekspedisi dengan ID #{$id} tidak ditemukan."
                ], 404);
            }
            abort(404, 'Program ekspedisi tidak ditemukan.');
        }

        if ($program->image && Storage::disk('public')->exists($program->image)) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => "Program ekspedisi '{$program->nama}' berhasil dihapus dari database."
            ], 200);
        }

        return redirect()->route('programs.index')->with('success', "Program ekspedisi '{$program->nama}' berhasil dihapus dari database.");
    }
}
