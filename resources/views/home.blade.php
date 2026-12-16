@extends('layouts.app')

@section('title', 'Alfa Train Information | Teman Perjalanan Anda')

@section('content')
    <section class="hero-section">
        <div class="container hero-container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6 hero-copy">
                    <span class="eyebrow">
                        <span class="eyebrow-dot"></span>
                        TEMAN PERJALANAN ANDA
                    </span>
                    <h1>Perjalanan Lebih Mudah, <span>Informasi Lebih Cepat.</span></h1>
                    <p class="hero-description">
                        Rencanakan perjalanan kereta dengan nyaman. Temukan jadwal dan informasi perjalanan dalam beberapa langkah mudah.
                    </p>
                    <a class="btn btn-primary btn-lg rounded-pill hero-cta" href="#cari-jadwal">
                        Cari jadwal kereta <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <div class="hero-trust d-flex align-items-center gap-3 mt-4">
                        <div class="trust-icons" aria-hidden="true">
                            <i class="bi bi-clock-history"></i>
                            <i class="bi bi-signpost-2"></i>
                            <i class="bi bi-train-front"></i>
                        </div>
                        <span>Informasi perjalanan yang ringkas dan praktis</span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual">
                        <img
                            src="{{ asset('images/kereta-api.jpeg') }}"
                            alt="Kereta api melaju di jalur perjalanan"
                            class="hero-image"
                        >
                        <div class="image-shade" aria-hidden="true"></div>
                        <div class="hero-image-label">
                            <span class="live-dot" aria-hidden="true"></span>
                            <span>
                                <strong>Mulai perjalananmu</strong>
                                <small>Temukan jadwal kereta pilihan</small>
                            </span>
                        </div>
                        <div class="hero-image-badge">
                            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                            <span>Jelajahi Indonesia</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="search-panel" id="cari-jadwal">
                <div class="search-heading">
                    <span class="search-icon"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <div>
                        <h2>Ke mana tujuanmu?</h2>
                        <p>Pilih stasiun keberangkatan dan tujuan</p>
                    </div>
                </div>

                <form action="{{ route('home') }}#jadwal" method="get" class="row g-3 align-items-end">
                    <div class="col-lg-4 col-md-5">
                        <label class="form-label" for="stasiun-asal">Stasiun asal</label>
                        <div class="select-wrap">
                            <i class="bi bi-circle-fill station-dot origin-dot" aria-hidden="true"></i>
                            <select id="stasiun-asal" name="asal" class="form-select">
                                <option value="">Pilih stasiun asal</option>
                                @foreach ($stasiunAwal as $stasiun)
                                    <option value="{{ $stasiun }}" @selected($asalTerpilih === $stasiun)>{{ $stasiun }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-5">
                        <label class="form-label" for="stasiun-tujuan">Stasiun tujuan</label>
                        <div class="select-wrap">
                            <i class="bi bi-geo-alt-fill station-dot destination-dot" aria-hidden="true"></i>
                            <select id="stasiun-tujuan" name="tujuan" class="form-select">
                                <option value="">Pilih stasiun tujuan</option>
                                @foreach ($stasiunTujuan as $stasiun)
                                    <option value="{{ $stasiun }}" @selected($tujuanTerpilih === $stasiun)>{{ $stasiun }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-2">
                        <button type="submit" class="btn btn-primary search-button w-100">
                            <i class="bi bi-search me-2" aria-hidden="true"></i>Cari jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="schedule-section section-space" id="jadwal">
        <div class="container">
            <div class="section-heading d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
                <div>
                    <span class="section-kicker">JADWAL KERETA</span>
                    <h2>Perjalanan yang <span>menginspirasi.</span></h2>
                    <p>Jadwal kereta yang tersedia untuk membantu merencanakan perjalananmu.</p>
                </div>
                <a href="#jadwal" class="text-link">Lihat jadwal <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>

            <div class="row g-4 mt-2">
                @forelse ($schedules as $schedule)
                    <div class="col-lg-4 col-md-6">
                        <article class="schedule-card h-100">
                            <img
                                class="schedule-card-photo"
                                src="{{ Storage::disk('public')->url($schedule->gambar) }}"
                                alt="Kereta {{ $schedule->nama_kereta }}"
                                loading="lazy"
                            >
                            <div class="schedule-card-top">
                                <span class="train-type"><i class="bi bi-train-front me-2" aria-hidden="true"></i>Jadwal kereta</span>
                                <span class="schedule-status">Terdaftar</span>
                            </div>
                            <h3>{{ $schedule->nama_kereta }}</h3>
                            <div class="route-line">
                                <div class="station-time">
                                    <strong>{{ substr($schedule->waktu_keberangkatan, 0, 5) }}</strong>
                                    <span>{{ $schedule->stasiun_awal }}</span>
                                </div>
                                <div class="route-track" aria-hidden="true">
                                    <i class="bi bi-circle-fill"></i>
                                    <span></span>
                                    <i class="bi bi-geo-alt-fill"></i>
                                    <small>Rute kereta</small>
                                </div>
                                <div class="station-time text-end">
                                    <strong>{{ substr($schedule->waktu_kedatangan, 0, 5) }}</strong>
                                    <span>{{ $schedule->stasiun_tujuan }}</span>
                                </div>
                            </div>
                            <div class="schedule-card-bottom">
                                <span><i class="bi bi-clock-history me-2" aria-hidden="true"></i>Waktu lokal</span>
                                <span class="schedule-price">{{ $schedule->created_at->format('d M Y') }}</span>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-schedule">
                            <i class="bi bi-train-front" aria-hidden="true"></i>
                            <h3>Jadwal belum tersedia</h3>
                            <p>Silakan kembali lagi setelah jadwal perjalanan ditambahkan.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <p class="schedule-note mt-4 mb-0">
                <i class="bi bi-info-circle me-2" aria-hidden="true"></i>
                Seluruh jadwal perjalanan yang tersimpan di Alfa Train Information.
            </p>
        </div>
    </section>

    <section class="benefits-section section-space" id="tentang">
        <div class="container">
            <div class="section-heading text-center mx-auto">
                <span class="section-kicker">KENAPA ALFA TRAIN?</span>
                <h2>Perjalanan nyaman <span>dimulai dari sini.</span></h2>
                <p>Kami membantu kamu menemukan informasi penting perjalanan kereta dengan mudah.</p>
            </div>

            <div class="row g-4 mt-4">
                <div class="col-md-4">
                    <article class="benefit-card h-100">
                        <span class="benefit-icon"><i class="bi bi-lightning-charge" aria-hidden="true"></i></span>
                        <h3>Informasi lebih cepat</h3>
                        <p>Temukan gambaran jadwal perjalanan dengan tampilan yang jelas dan mudah dipahami.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="benefit-card h-100">
                        <span class="benefit-icon benefit-icon-cyan"><i class="bi bi-compass" aria-hidden="true"></i></span>
                        <h3>Mudah merencanakan rute</h3>
                        <p>Pilih stasiun asal dan tujuan untuk mulai menyusun rencana perjalananmu.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="benefit-card h-100">
                        <span class="benefit-icon benefit-icon-soft"><i class="bi bi-phone" aria-hidden="true"></i></span>
                        <h3>Nyaman di berbagai layar</h3>
                        <p>Akses informasi perjalanan melalui desktop, tablet, maupun ponsel.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection
