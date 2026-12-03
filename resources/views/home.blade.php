@extends('layouts.app')

@section('title', 'Beranda - KursusKu')

@section('content')

{{-- HERO SECTION --}}
<section class="hero" id="beranda">
    <div class="container hero-content">
        <div class="hero-text">
            <span class="eyebrow">Ruang belajar untuk masa depan</span>

            <h1>
                Upgrade dirimu,<br>
                rancang <span>masa depanmu.</span>
            </h1>

            <p>
                Tingkatkan kemampuan digitalmu melalui kursus yang praktis,
                fleksibel, dan menyenangkan. Mulai dari langkah kecil,
                tumbuh menjadi lebih hebat.
            </p>

            <div class="hero-actions">
                <a href="#kursus" class="btn">Mulai Belajar ↗</a>
                <a href="#tentang" class="btn btn-outline">Jelajahi Kursus</a>
            </div>

            <div class="hero-stats">
                <div>
                    <strong>{{ count($featured) }}+</strong>
                    <span>Pilihan program</span>
                </div>
                <div>
                    <strong>100%</strong>
                    <span>Belajar fleksibel</span>
                </div>
                <div>
                    <strong>Online</strong>
                    <span>Belajar dari mana saja</span>
                </div>
            </div>
        </div>

        <div class="hero-card">
            <div class="hero-card-top">
                <span class="circle-icon">✦</span>
                <span class="status-label">Your learning era</span>
            </div>

            <div class="hero-illustration">
                <div class="screen">
                    <div class="screen-bar"></div>
                    <div class="screen-line long"></div>
                    <div class="screen-line"></div>
                    <div class="screen-code">&lt; learn / grow / repeat &gt;</div>
                </div>
            </div>

            <span class="eyebrow">Your daily reminder</span>
            <h3>Make your own magic.</h3>
            <p>Pelan-pelan tidak apa-apa. Yang penting terus bertumbuh.</p>

            <div class="progress-info">
                <span>Progress perjalananmu</span>
                <strong>01 / 03</strong>
            </div>

            <div class="progress-bar">
                <span></span>
            </div>
        </div>
    </div>
</section>

{{-- KURSUS SECTION DI BERANDA --}}
<section class="section courses" id="kursus">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Find your next skill</span>
            <h2>Kecil langkahnya,<br>besar perkembangannya.</h2>
            <p>
                Pilih program yang kamu suka dan mulai bangun kemampuan
                digitalmu dari sekarang.
            </p>
        </div>

        <div class="course-grid">
            @forelse ($featured as $course)
                <article class="course-card">
                    <div class="course-icon">
                        @if (($course['code'] ?? '') === 'WEB-01')
                            &lt;/&gt;
                        @elseif (($course['code'] ?? '') === 'PHP-01')
                            PHP
                        @else
                            ✦
                        @endif
                    </div>

                    <span class="course-code">
                        {{ $course['code'] ?? 'KURSUS' }}
                    </span>

                    <h3>{{ $course['name'] }}</h3>
                    <p>{{ $course['description'] }}</p>

                    <div class="course-detail">
                        <span>Biaya kursus</span>
                        <strong>
                            Rp {{ number_format($course['fee'], 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="course-detail">
                        <span>Sisa kursi</span>
                        <strong>
                            {{ max(0, $course['quota'] - $course['registered']) }}
                            kursi
                        </strong>
                    </div>

                    @if ($course['registered'] >= $course['quota'])
                        <span class="course-status full">Kelas penuh</span>
                        <span class="course-link" aria-disabled="true">
                            Kuota habis
                        </span>
                    @else
                        <span class="course-status available">
                            Pendaftaran tersedia
                        </span>

                        <a href="{{ route('enrollments.create') }}" class="course-link">
                            Ikut kelas ini <span>↗</span>
                        </a>
                    @endif
                </article>
            @empty
                <p>Belum ada kursus yang tersedia.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- TENTANG KURSUSKU --}}
<section class="about section" id="tentang">
    <div class="container">
        <div class="about-wrapper">

            <div class="about-left">
                <span class="eyebrow">ABOUT KURSUSKU</span>

                <h2>
                    Tempat bertumbuh dan menemukan
                    <span>potensi terbaikmu.</span>
                </h2>

                <p>
                    KursusKu hadir sebagai ruang belajar digital yang membantu
                    kamu mengembangkan keterampilan, menambah wawasan, dan
                    mempersiapkan diri menghadapi masa depan.
                </p>

                <a href="#kursus" class="about-button">
                    Kenali Program Kami <span>↗</span>
                </a>
            </div>

            <div class="about-right">
                <div class="about-decoration">♡</div>

                <div class="about-main-card">
                    <span class="about-icon">✦</span>

                    <h3>Learn Something New</h3>

                    <p>
                        Setiap langkah kecil dalam belajar adalah awal
                        dari perubahan besar.
                    </p>

                    <div class="about-line"></div>

                    <div class="about-points">
                        <div>
                            <span>01</span>
                            Belajar dengan fleksibel
                        </div>

                        <div>
                            <span>02</span>
                            Mengembangkan keterampilan
                        </div>

                        <div>
                            <span>03</span>
                            Mempersiapkan masa depan
                        </div>
                    </div>
                </div>

                <div class="about-small-card">
                    <strong>♡</strong>
                    <span>Grow at your own pace.</span>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- KEUNGGULAN SECTION --}}
<section class="section" id="keunggulan">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Why choose KursusKu?</span>

            <h2>
                Belajar lebih mudah,<br>
                berkembang lebih jauh.
            </h2>

            <p>
                Temukan pengalaman belajar digital yang praktis dan
                sesuai dengan kebutuhanmu.
            </p>
        </div>

        <div class="course-grid">
            <article class="course-card">
                <div class="course-icon">✦</div>
                <h3>Belajar Fleksibel</h3>
                <p>
                    Kamu bisa mengenal dan memilih program kursus sesuai
                    kebutuhan dan waktu belajarmu.
                </p>
            </article>

            <article class="course-card">
                <div class="course-icon">&lt;/&gt;</div>
                <h3>Materi Digital</h3>
                <p>
                    Kembangkan kemampuan teknologi dan keterampilan digital
                    melalui pilihan program yang tersedia.
                </p>
            </article>

            <article class="course-card">
                <div class="course-icon">♡</div>
                <h3>Informasi Transparan</h3>
                <p>
                    Lihat informasi biaya, kuota, dan ketersediaan kursus
                    sebelum melakukan pendaftaran.
                </p>
            </article>
        </div>
    </div>
</section>

@endsection
