<x-app-layout>
    <div class="container mt-4">
        <div class="card text-primary-custom" style="border-color:#1f1f1d;">
            <div class="card-header bg-primary-custom">
                <h4 class="card-title">{{ $title }}</h4>
            </div>
            <div class="card-body bg-secondary-custom">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ url('/mahasiswa/store') }}" method="post">
                    @csrf
                    <div class="mb-3 form-group">
                        <label for="nim">NIM</label>
                        <input type="text" name="nim" id="nim" required class="form-control bg-form-custom">
                    </div>
                    <div class="mb-3 form-group">
                        <label for="nama">Nama</label>
                        <input type="text" name="nama" id="nama" required class="form-control bg-form-custom">
                    </div>
                    <div class="mb-3 form-group">
                        <label for="kelamin">Jenis Kelamin</label>
                        <select name="kelamin" id="kelamin" class="form-control bg-form-custom">
                            <option value="">Pilih</option>
                            <option value="P">Perempuan</option>
                            <option value="L">Laki-Laki</option>
                        </select>
                    </div>
                    <div class="mb-3 form-group">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat" id="alamat" class="form-control bg-form-custom" cols="30" rows="10"></textarea>
                    </div>

                    <button type="submit" class="btn btn-custom">Simpan</button>

                    <a href="{{ url('/mahasiswa') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

</x-app-layout>
