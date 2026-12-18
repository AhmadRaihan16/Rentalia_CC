@section('title', 'Home Rentalia')
<div>
    <div class="search-container-navbar d-none d-lg-block">
        <div class="position-relative">
            <div class="input-group shadow-sm rounded-pill bg-light overflow-hidden" style="width: 400px; border: 1px solid #f0f0f0;">
                <span class="input-group-text border-0 bg-transparent ps-3">
                    <i class="fa fa-search text-muted small"></i>
                </span>
                <input type="text" 
                       wire:model.live.debounce.300ms="search" 
                       class="form-control border-0 bg-transparent py-2 px-1" 
                       placeholder="Cari merk mobil..."
                       style="font-size: 0.85rem; box-shadow: none;">
            </div>

            @if(count($searchResults ?? []) > 0)
                <div class="position-absolute w-100 bg-white shadow-lg rounded-4 mt-2 overflow-hidden border" style="z-index: 9999;">
                    <div class="list-group list-group-flush">
                        @foreach($searchResults as $m)
                            <button wire:click="$set('search', '{{ $m->Merk }}')" 
                                    class="list-group-item list-group-item-action border-0 d-flex align-items-center py-2 text-start">
                                <img src="{{ $m->foto_url }}" width="40" height="30" class="rounded me-3" style="object-fit: cover;">
                                <div>
                                    <div class="small fw-bold text-dark mb-0">{{ $m->Merk }}</div>
                                    <div class="fw-bold" style="font-size: 10px; color: #2563eb;">Rp {{ number_format($m->Harga, 0, ',', '.') }}</div>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="container-fluid px-0">
        <div class="row g-0 mb-5">
            <div class="col-12">
                <div class="position-relative overflow-hidden w-100" 
                     style="background: linear-gradient(135deg, #fde047 0%, #facc15 55%, #f59e0b 100%); min-height: 420px; margin-top: 44px; border-radius: 36px; box-shadow: 0 20px 45px rgba(234, 179, 8, 0.25);">
                    <div class="position-absolute w-100 h-100" style="background: radial-gradient(circle at 12% 20%, rgba(255, 255, 255, 0.35) 0%, transparent 55%); z-index: 1;"></div>
                    <div class="px-4 px-lg-5" style="padding-top: 3rem; padding-bottom: 5rem;">
                        <div class="row align-items-center g-4" style="min-height: 310px;">
                            <div class="col-lg-6 ps-lg-3 text-dark position-relative" style="z-index: 5;">
                                <span class="badge rounded-pill mb-3 px-3 py-2 text-uppercase fw-bold" 
                                      style="background: rgba(15, 23, 42, 0.08); backdrop-filter: blur(10px); border: 1px solid rgba(15, 23, 42, 0.14); letter-spacing: 2px; font-size: 0.65rem; color: #0f172a;">
                                    @auth Welcome Back @else Luxury Rental Experience @endauth
                                </span>
                                
                                <h1 class="fw-bold mb-3" style="font-size: 3rem; letter-spacing: -1.5px; line-height: 1.1; color: #0f172a;">
                                    @auth
                                        Halo, <span class="text-gradient">{{ auth()->user()->name }}</span>.
                                    @else
                                        Sewa Mobil <span class="text-gradient">Impian Anda</span>.
                                    @endauth
                                </h1>

                                <p class="fs-5 mb-4 fw-normal" style="max-width: 500px; color: rgba(15, 23, 42, 0.82);">
                                    @auth
                                        Temukan armada terbaik untuk perjalanan eksklusif Anda hari ini.
                                    @else
                                        Nikmati pengalaman berkendara dengan mobil impian anda dengan pilihan armada terbaru dan terlengkap di <span class="fw-bold">RENTALIA</span>.
                                    @endauth
                                </p>

                                @guest
                                    <div class="d-flex gap-3">
                                        <a href="/login" class="btn rounded-pill px-4 py-2 fw-bold shadow-sm" style="background-color: #0f172a; border-color: #0f172a; color: white;">Mulai Sekarang</a>
                                        <a href="#katalog" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-bold">Lihat Armada</a>
                                    </div>
                                @endguest
                            </div>
                            <div class="col-lg-6 d-none d-lg-block text-center text-lg-end pe-lg-2 position-relative">
                                <img src="{{ asset('img/banner.png') }}" 
                                     style="width: 100%; max-width: 580px; filter: drop-shadow(0 18px 30px rgba(15, 23, 42, 0.28)); z-index: 10; position: relative;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
        <div class="px-4" id="katalog">
            <div class="row mb-5 g-3 align-items-end justify-content-center" style="margin-top: -55px; position: relative; z-index: 20;">
                <div class="col-md-10">
                    <div class="bg-white p-4 shadow-lg border-0" style="border-radius: 30px;">
                        <div class="row g-3">
                            <div class="col-md-4 border-end">
                                <label class="small text-muted fw-bold mb-2 text-uppercase">
                                    <i class="fa fa-car me-2" style="color: #2563eb;"></i>Merk Mobil
                                </label>
                                <select wire:model.live="filterMerk" class="form-select border-0 bg-light rounded-pill">
                                    <option value="">Semua Merk</option>
                                    <option value="Toyota">Toyota</option>
                                    <option value="Honda">Honda</option>
                                    <option value="Suzuki">Suzuki</option>
                                    <option value="Daihatsu">Daihatsu</option>
                                    <option value="Mitsubishi">Mitsubishi</option>
                                </select>
                            </div>

                            <div class="col-md-4 border-end">
                                <label class="small text-muted fw-bold mb-2 text-uppercase">
                                    <i class="fa fa-users me-2" style="color: #2563eb;"></i>Kapasitas
                                </label>
                                <select wire:model.live="filterKapasitas" class="form-select border-0 bg-light rounded-pill">
                                    <option value="">Semua Kursi</option>
                                    <option value="4">4 Kursi</option>
                                    <option value="5">5 Kursi</option>
                                    <option value="7">7 Kursi</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="small text-muted fw-bold mb-2 text-uppercase">
                                    <i class="fa fa-tag me-2" style="color: #2563eb;"></i>Harga / Hari
                                </label>
                                <select wire:model.live="filterHarga" class="form-select border-0 bg-light rounded-pill">
                                    <option value="">Semua Harga</option>
                                    <option value="murah">< Rp 350rb</option>
                                    <option value="menengah">Rp 350rb - 500rb</option>
                                    <option value="mahal">> Rp 500rb</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                @forelse($mobils as $mobil)
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden card-hover">
                            <div class="position-relative">
                                <div style="height: 180px; width: 100%; overflow: hidden; background-color: #f8f9fa;">
                                    <img src="{{ $mobil->foto_url }}" class="w-100 h-100" style="object-fit: contain;">
                                </div>
                                <span class="position-absolute top-0 end-0 m-3 badge rounded-pill bg-white text-dark shadow-sm px-3 py-2 small fw-bold">
                                    {{ $mobil->Jenis }}
                                </span>
                            </div>
                            
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="fw-bold mb-1">{{ $mobil->Merk }}</h5>
                                <p class="text-muted small mb-3">
                                    <i class="fa fa-users me-1" style="color: #2563eb;"></i> {{ $mobil->Kapasitas }} Kursi
                                </p>
                                
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="fw-bold mb-0" style="color: #2563eb;">Rp {{ number_format($mobil->Harga, 0, ',', '.') }}</h6>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">Tersedia</span>
                                    </div>
                                    <a href="{{ route('transaksi.create', $mobil->id) }}" class="btn w-100 rounded-pill fw-bold py-2 shadow-sm" style="background-color: #2563eb; border-color: #2563eb; color: white;">
                                        Sewa Sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h5 class="text-muted">Mobil tidak ditemukan</h5>
                    </div>
                @endforelse
            </div>
            <div class="mt-5 mb-5 d-flex flex-column align-items-center">
                <div class="pagination-dot-style">
                    {{ $mobils->links() }}
                </div>
            </div>
        </div>
    </div>

    <style>
        .search-container-navbar { position: fixed; top: 12px; left: 180px; z-index: 1050; }
        .text-gradient {
            background: linear-gradient(to right, #1e3a8a, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .card-hover { transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); }
        .card-hover:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important; }

        .pagination-dot-style nav > div:first-child { display: none !important; }
        .pagination-dot-style .pagination {
            display: flex !important; gap: 12px; background: white; padding: 10px 20px;
            border-radius: 50px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border: 1px solid #f0f0f0;
        }
        .pagination-dot-style .page-item .page-link {
            width: 35px; height: 35px; border-radius: 50% !important; display: flex;
            align-items: center; justify-content: center; border: none; background: #f8f9fa;
            color: #888; font-weight: 700; font-size: 13px; transition: 0.3s;
        }
        .pagination-dot-style .page-item.active .page-link {
            background-color: #2563eb !important; color: white !important; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
        }
        
        .btn:hover {
            filter: brightness(90%);
            transition: 0.2s;
        }
    </style>
</div>