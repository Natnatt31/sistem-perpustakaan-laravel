* Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus');
    }
=======
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        try {
            $nama = $mahasiswa->nama; // Store name before deletion for message
            $mahasiswa->delete();

            return redirect()->route('mahasiswa.index')->with('success', "Mahasiswa {$nama} berhasil dihapus");
        } catch (\Exception $e) {
            return redirect()->route('mahasiswa.index')->with('error', 'Terjadi kesalahan saat menghapus mahasiswa');
        }
    }
