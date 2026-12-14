<div class="container-fluid pt-3">
    <div class="row">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Update Mobil</h6>
                <form method="POST" action="{{ route('mobil.update', $id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4 text-center">
                        <label class="form-label d-block small fw-bold text-muted">Foto Saat Ini</label>
                        @if($data_lama_foto)
                            <img src="{{ \App\Models\Mobil::fotoUrl($data_lama_foto) }}" class="img-fluid rounded shadow-sm" style="max-height: 150px;">
                        @else
                            <div class="py-3 bg-white border rounded small text-muted">Tidak ada foto</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="Plat_nomor" class="form-label">Plat Nomor</label>
                        <input type="text" class="form-control" name="Plat_nomor" id="Plat_nomor" value="{{ old('Plat_nomor', $Plat_nomor) }}">
                        @error('Plat_nomor')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Merk" class="form-label">Merk</label>
                        <input type="text" class="form-control" name="Merk" id="Merk" value="{{ old('Merk', $Merk) }}">
                        @error('Merk')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Jenis" class="form-label">Jenis Mobil</label>
                        <select class="form-select" name="Jenis" id="Jenis">
                            <option value="">--Pilih--</option>
                            <option value="Sedan" @selected(old('Jenis', $Jenis) === 'Sedan')>Sedan</option>
                            <option value="SUV" @selected(old('Jenis', $Jenis) === 'SUV')>SUV</option>
                            <option value="LCGC" @selected(old('Jenis', $Jenis) === 'LCGC')>LCGC</option>
                            <option value="MPV" @selected(old('Jenis', $Jenis) === 'MPV')>MPV</option>
                        </select>
                        @error('Jenis')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Kapasitas" class="form-label">Kapasitas</label>
                        <input type="text" class="form-control" name="Kapasitas" id="kapasitas" value="{{ old('Kapasitas', $Kapasitas) }}">
                        @error('Kapasitas')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Harga" class="form-label">Harga</label>
                        <input type="text" class="form-control" name="Harga" id="Harga" value="{{ old('Harga', $Harga) }}">
                        @error('Harga')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="Foto" class="form-label">Ganti Foto Mobil (Opsional)</label>
                        <input type="file" class="form-control" name="Foto" id="Foto" accept="image/*">
                        @error('Foto')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary py-2 fw-bold">Update Data Mobil</button>
                        <button type="button" 
                                class="btn btn-outline-secondary py-2" 
                                data-bs-dismiss="offcanvas" 
                                wire:click="$set('editPage', false)">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>