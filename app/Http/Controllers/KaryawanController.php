<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    /**
     * Tampilkan semua data karyawan.
     */
    public function index()
    {
        $karyawans = Karyawan::with(['user', 'perusahaan'])->get();
        return response()->json($karyawans);
    }

    /**
     * Simpan data karyawan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'perusahaan_id' => 'required|exists:perusahaan,id',
            'nama' => 'required|string|max:150',
            'alamat' => 'required|string|max:50|unique:karyawans,alamat',
            'nip' => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:l,p',
        ]);

        $karyawan = Karyawan::create($validated);
        return response()->json($karyawan, 201);
    }

    /**
     * Tampilkan detail karyawan tertentu.
     */
    public function show($id)
    {
        $karyawan = Karyawan::with(['user', 'perusahaan'])->findOrFail($id);
        return response()->json($karyawan);
    }

    /**
     * Update data karyawan.
     */
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'perusahaan_id' => 'sometimes|exists:perusahaan,id',
            'nama' => 'sometimes|string|max:150',
            'alamat' => 'sometimes|string|max:50|unique:karyawans,alamat,' . $id . ',karyawan_id',
            'nip' => 'sometimes|string|max:20',
            'tanggal_lahir' => 'sometimes|date',
            'jenis_kelamin' => 'sometimes|in:l,p',
        ]);

        $karyawan->update($validated);
        return response()->json($karyawan);
    }

    /**
     * Hapus data karyawan.
     */
    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->delete();

        return response()->json(['message' => 'Karyawan berhasil dihapus']);
    }
}