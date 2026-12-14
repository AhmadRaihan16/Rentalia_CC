<div class="container-fluid pt-3"> <div class="row">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Tambah Mobil</h6>
                <form method="POST" action="{{ route('mobil.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="Plat_nomor" class="form-label">Plat Nomor</label>
                        <input type="text" class="form-control" name="Plat_nomor" id="Plat_nomor" value="{{ old('Plat_nomor') }}">
                        @error('Plat_nomor')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="Merk" class="form-label">Merk</label>
                        <input type="text" class="form-control" name="Merk" id="Merk" value="{{ old('Merk') }}">
                        @error('Merk')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Jenis" class="form-label">Jenis Mobil</label>
                        <select class="form-select" name="Jenis" id="Jenis">
                            <option value="">--Pilih--</option>
                            <option value="Sedan" @selected(old('Jenis') === 'Sedan')>Sedan</option>
                            <option value="SUV" @selected(old('Jenis') === 'SUV')>SUV</option>
                            <option value="LCGC" @selected(old('Jenis') === 'LCGC')>LCGC</option>
                            <option value="MPV" @selected(old('Jenis') === 'MPV')>MPV</option>
                        </select>
                        @error('Jenis')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Kapasitas" class="form-label">Kapasitas</label>
                        <input type="text" class="form-control" name="Kapasitas" id="kapasitas" value="{{ old('Kapasitas') }}">
                        @error('Kapasitas')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Harga" class="form-label">Harga</label>
                        <input type="text" class="form-control" name="Harga" id="Harga" value="{{ old('Harga') }}">
                        @error('Harga')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Foto" class="form-label">Foto Mobil</label>
                        <input type="file" class="form-control" name="Foto" id="Foto" accept="image/*">
                        @error('Foto')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary py-2">Tambah Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>