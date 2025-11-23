<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Kategori;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use PHPUnit\Framework\MockObject\ReturnValueNotConfiguredException;

use function Pest\Laravel\delete;

class ArsipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Arsip::with(['kategori', 'user']);
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('nomor_surat', 'like', '%' . $search . '%');
            });
        }
        $arsips = $query->latest()->paginate(10);
        $arsips->appends($request->all());
        return view('arsip.index', compact('arsips'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('arsip.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nomor_surat' => 'required|string|max:255|unique:arsips',
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'nullable|string',
            'tanggal_surat' => 'required|date',
            'tipe_surat' => 'required|in:Masuk,Keluar',
            'file_surat' => [
                'required',
                'file',
                'mimes:pdf',
                'max:2048',
            ],
            [
                'nomor_surat.unique' => 'Nomor surat ini sudah terdaftar di sistem.',
                'file_surat.mimes' => 'File harus berformat PDF.',
                'file_surat.max' => 'Ukuran file maksimal adalah 2MB.',
            ],
        ]);

        //Handle File Upload
        if ($request->hasFile('file_surat')) {
            $file = $request->file('file_surat');
            $filename = time() . '_' . \Illuminate\Support\Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('arsip-files', $filename, 'public');
            $validatedData['file_path'] = $path;
        }

        $validatedData['user_id'] = Auth::id();
        Arsip::create($validatedData);
        return redirect()->route('arsip.index')->with('success', 'Arsip baru berhasil di upload dan disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $arsip = Arsip::findOrFail($id);
        $kategoris = Kategori::all();
        return view('arsip.edit', compact('arsip', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $arsip = Arsip::findOrFail($id);
        $validatedData = $request->validate([
            'nomor_surat' => 'required|string|max:255|unique:arsips,nomor_surat,' . $arsip->id,
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'nullable|string',
            'tanggal_surat' => 'required|date',
            'tipe_surat' => 'required|in:Masuk,Keluar',

            'file_surat' => [
                'nullable',
                'file',     
                'mimes:pdf', 
                'max:2048',  
            ],
            ], [
                'nomor_surat.unique' => 'Nomor surat ini sudah digunakan arsip lain.',
            'file_surat.mimes' => 'File pengganti harus berformat PDF.',
            'file_surat.max' => 'Ukuran file maksimal adalah 2MB.',
            ]);
            if ($request->hasFile('file_surat')){
                Storage::disk('public')->delete($arsip->file_path);
                $file = $request->file('file_surat');
                $filename = time() . '_' . \Illuminate\Support\Str::random(10) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('arsip-files', $filename, 'public');
                $validatedData['file_path'] = $path;
            }
        $arsip->update($validatedData);
        return redirect()->route('arsip.index')->with('success', 'Data arsip berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $arsip = Arsip::findOrFail($id);
        if(Storage::disk('public')->exists('file_path')){
            Storage::disk('public')->delete($arsip->file_path);
        }
       $arsip->delete();
       return redirect()->route('arsip.index')->with('success', 'Arsip dan file berhasil dihapus'); 
    }
    
    public function viewPdf(Arsip $arsip) {
        return view('arsip.show', compact('arsip'));
    }
}
