<x-app-layout>
    <div class="container mt-4" >
        <div class="card" style="border-color:#1f1f1d;">
            <h4 class="card-header bg-primary-custom text-primary-custom">Tabel Mahasiswa</h4>
            <div class="card-body bg-secondary-custom">

                <a href="/mahasiswa/create" class="mb-4 btn btn-custom">Tambah Data</a>

                <div class="table-responsive">

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class=" w-100 bg-table-custom">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mahasiswa as $item)
                                <tr class="my-2">
                                    <td>{{ $mahasiswa->firstItem() + $loop->index }}</td>
                                    <td>{{ $item->nim }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->kelamin }}</td>
                                    <td>{{ $item->alamat }}</td>
                                    <td>
                                        <a href="/mahasiswa/{{ $item->id }}/edit" class="btn btn-warning">Edit</a>
                                        <form action="/mahasiswa/{{ $item->id }}" method="POST"
                                            class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"
                                                onclick="confirm('Apakah anda yakin?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data temukan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $mahasiswa->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
