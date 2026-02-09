<h1>Daftar Tamu</h1>
<a href="{{ route('tamu.create') }}">Tambah Tamu</a>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    @foreach($tamu as $t)
    <tr>
        <td>{{ $t->id }}</td>
        <td>{{ $t->nama }}</td>
        <td>{{ $t->email }}</td>
        <td>{{ $t->status_datang ? 'Hadir' : 'Belum' }}</td>
        <td>
            <a href="{{ route('tamu.edit',$t->id) }}">Edit</a>
            <form action="{{ route('tamu.destroy',$t->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
            <a href="{{ route('tamu.profil',$t->id) }}">Profil</a>
        </td>
    </tr>
    @endforeach
</table>
