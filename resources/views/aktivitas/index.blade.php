<body>
    @include('layouts.header')

    <h2 style="text-align: center">Selamat Datang di Halaman Aktivitas</h2>
    
    
    <div class="container mt-5 mb-5">
        <h2 class="mb-4">Daftar Aktivitas</h2>
        <a href="{{route('aktivitas.create')}}" class="btn btn-primary mb-3"> 
        +tambah aktivitas
    </a>
        <table class="table table-bordered" border="1">
            <thead>
                <tr>
                    <th>Nama Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr>
                        <td>{{ $item->nama_aktivitas }}</td>
                        <td>{{ $item->deskripsi }}</td>
                        <td>{{ date('d-m-Y', strtotime($item->tanggal)) }}</td>
                        <td>{{ $item->status ? 'selesai' : 'Belum selesai' }}</td>
                        <td>
                            <a href="{{ route('aktivitas.show', $item->id )}}" class="btn btn-info btn-sm">lihat </a>
                            <a href="{{ route('aktivitas.edit', $item->id )}}" class="btn btn-info btn-sm">edit </a>
                            <form action="{{ route('aktivitas.destroy',$item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"  class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda yakin ingin menghapus aktivitas ini?')">Hapus</button>
                    
                            </form>

                        
                    </tr>
                @endforeach
            </tbody>

        </table>

    </div>
     @include('layouts.footer')
</body>