<h2>Tambah Mahasiswa</h2>

<form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Nama:</label>
    <input type="text" name="nama"><br>

    <label>NIM:</label>
    <input type="text" name="nim"><br>

    <label>Semester:</label>
    <input type="number" name="semester"><br>

    <label>Foto:</label>
    <input type="file" name="foto"><br><br>

    <button type="submit">Simpan</button>
</form>
