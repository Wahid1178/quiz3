<h2>Data Mahasiswa</h2>
<a href="{{ route('mahasiswa.create') }}">Tambah Data</a>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Semester</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $m)
    <tr>
        <td>{{ $m->id }}</td>
        <td>{{ $m->nama }}</td>
        <td>{{ $m->nim }}</td>
        <td>{{ $m->semester }}</td>
        <td>
            @if($m->foto)
            <img src="{{ asset('foto/'.$m->foto) }}" width="60">
            @endif
        </td>
        <td>
            <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
