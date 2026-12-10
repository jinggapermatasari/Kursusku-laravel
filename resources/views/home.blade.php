@extends('layouts.app')

@section('title', 'Beranda - KursusKu')

@section('content')

<style>
    /* =====================================
       HERO ILLUSTRATION - KURSUSKU
    ===================================== */

    .learning-visual {
        position: relative;
        min-height: 330px;
        margin: 25px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #fce9ef, #f8cbd8);
        border-radius: 22px;
        overflow: hidden;
    }

    .learning-visual::before,
    .learning-visual::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(128, 0, 32, .08);
    }

    .learning-visual::before {
        width: 210px;
        height: 210px;
        top: -90px;
        right: -50px;
    }

    .learning-visual::after {
        width: 150px;
        height: 150px;
        bottom: -80px;
        left: -30px;
    }

    .laptop {
        position: relative;
        z-index: 2;
        width: 76%;
        max-width: 340px;
        margin-top: 25px;
    }

    .laptop-screen {
        padding: 12px;
        background: #fff;
        border: 7px solid #4b1427;
        border-radius: 14px 14px 7px 7px;
        box-shadow: 0 18px 35px rgba(75, 0, 25, .18);
    }

    .laptop-header {
        display: flex;
        align-items: center;
        gap: 7px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f0dce3;
        color: #800020;
        font-size: 10px;
        font-weight: 800;
    }

    .mini-logo {
        width: 22px;
        height: 22px;
        display: grid;
        place-items: center;
        border-radius: 6px;
        background: #800020;
        color: white;
    }

    .online-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #35ae73;
        margin-left: auto;
    }

    .learning-content {
        padding: 17px 8px 9px;
    }

    .mini-caption {
        color: #a36b7d;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .learning-content h3 {
        color: #590018;
        font-size: 20px;
        line-height: 1.25;
        margin: 7px 0 13px;
    }

    .learning-progress {
        height: 6px;
        background: #f3dce4;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 14px;
    }

    .learning-progress span {
        display: block;
        width: 68%;
        height: 100%;
        background: #800020;
        border-radius: 10px;
    }

    .lesson-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px;
        margin-top: 7px;
        background: #fff6f8;
        border-radius: 8px;
    }

    .lesson-icon {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 7px;
        background: #800020;
        color: white;
        font-size: 10px;
        font-weight: 800;
    }

    .lesson-row strong,
    .lesson-row small {
        display: block;
    }

    .lesson-row strong {
        color: #590018;
        font-size: 9px;
    }

    .lesson-row small {
        margin-top: 3px;
        color: #927d85;
        font-size: 8px;
    }

    .laptop-base {
        width: 112%;
        height: 11px;
        margin-left: -6%;
        background: linear-gradient(#d8cbd0, #a9919a);
        border-radius: 2px 2px 12px 12px;
        box-shadow: 0 8px 12px rgba(75, 0, 25, .15);
    }

    .floating-label {
        position: absolute;
        z-index: 3;
        padding: 10px 13px;
        background: white;
        color: #70001f;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(75, 0, 25, .12);
        font-size: 10px;
        font-weight: 700;
    }

    .floating-label span {
        margin-right: 5px;
    }

    .label-one {
        top: 35px;
        left: 10px;
    }

    .label-two {
        bottom: 35px;
        right: 10px;
    }

    .book-decoration {
        position: absolute;
        bottom: 22px;
        left: 22px;
        z-index: 2;
        display: flex;
        align-items: flex-end;
        gap: 3px;
    }

    .book {
        width: 17px;
        border-radius: 3px 3px 1px 1px;
        box-shadow: 2px 2px 4px rgba(75, 0, 25, .12);
    }

    .book-one {
        height: 38px;
        background: #800020;
    }

    .book-two {
        height: 47px;
        background: white;
        border: 1px solid #e6c4d0;
    }

    .book-three {
        height: 32px;
        background: #c66c88;
    }

    .sparkle {
        position: absolute;
        z-index: 1;
        color: #800020;
    }

    .sparkle-one {
        top: 35px;
        right: 65px;
        font-size: 25px;
    }

    .sparkle-two {
        bottom: 65px;
        left: 75px;
        font-size: 28px;
    }

    .sparkle-three {
        top: 100px;
        left: 35px;
        font-size: 17px;
    }

    .visual-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .visual-footer h3 {
        margin: 7px 0;
        color: white;
        font-size: 21px;
    }

    .visual-footer p {
        color: rgba(255,255,255,.8);
        font-size: 12px;
    }

    .visual-footer-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        background: white;
        color: #800020;
        border-radius: 50%;
        font-size: 20px;
    }

    @media (max-width: 600px) {
        .learning-visual {
            min-height: 280px;
        }

        .learning-content h3 {
            font-size: 17px;
        }

        .floating-label {
            font-size: 8px;
            padding: 8px;
        }
    }
</style>


{{-- =====================================
     HERO SECTION
===================================== --}}

<section class="hero" id="beranda">

    <div class="container hero-content">

        {{-- HERO TEXT --}}

        <div class="hero-text">

            <span class="eyebrow">
                Ruang belajar untuk masa depan
            </span>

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

                <a href="#kursus" class="btn">
                    Mulai Belajar ↗
                </a>

                <a href="#tentang" class="btn btn-outline">
                    Jelajahi Kursus
                </a>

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


        {{-- HERO ILLUSTRATION BARU --}}

        <div class="hero-card">

            <div class="hero-card-top">

                <span class="circle-icon">✦</span>

                <span class="status-label">
                    Digital Learning Space
                </span>

            </div>


            <div class="learning-visual">

                {{-- LABEL MELAYANG --}}

                <div class="floating-label label-one">
                    <span>✦</span> Belajar Online
                </div>

                <div class="floating-label label-two">
                    <span>✓</span> Materi Terstruktur
                </div>


                {{-- LAPTOP --}}

                <div class="laptop">

                    <div class="laptop-screen">

                        <div class="laptop-header">

                            <span class="mini-logo">K</span>

                            <span>KursusKu</span>

                            <span class="online-dot"></span>

                        </div>


                        <div class="learning-content">

                            <span class="mini-caption">
                                YOUR NEXT SKILL
                            </span>

                            <h3>
                                Learn Something<br>
                                New Today.
                            </h3>

                            <div class="learning-progress">
                                <span></span>
                            </div>


                            <div class="lesson-row">

                                <div class="lesson-icon">
                                    &lt;/&gt;
                                </div>

                                <div>
                                    <strong>Web Development</strong>
                                    <small>Belajar keterampilan digital</small>
                                </div>

                            </div>


                            <div class="lesson-row">

                                <div class="lesson-icon">
                                    PHP
                                </div>

                                <div>
                                    <strong>Programming Class</strong>
                                    <small>Mulai dari dasar</small>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="laptop-base"></div>

                </div>


                {{-- DEKORASI BUKU --}}

                <div class="book-decoration">

                    <div class="book book-one"></div>
                    <div class="book book-two"></div>
                    <div class="book book-three"></div>

                </div>


                {{-- DEKORASI BINTANG --}}

                <div class="sparkle sparkle-one">✦</div>
                <div class="sparkle sparkle-two">✧</div>
                <div class="sparkle sparkle-three">✦</div>

            </div>


            {{-- FOOTER ILUSTRASI --}}

            <div class="visual-footer">

                <div>

                    <span class="eyebrow">
                        YOUR LEARNING JOURNEY
                    </span>

                    <h3>
                        Make your own progress.
                    </h3>

                    <p>
                        Mulai belajar hari ini, berkembang setiap hari.
                    </p>

                </div>

                <div class="visual-footer-icon">
                    ↗
                </div>

            </div>

        </div>

    </div>

</section>


{{-- =====================================
     KURSUS SECTION
===================================== --}}

<section class="section courses" id="kursus">

    <div class="container">

        <div class="section-heading">

            <span class="eyebrow">
                Find your next skill
            </span>

            <h2>
                Kecil langkahnya,<br>
                besar perkembangannya.
            </h2>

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


                    <h3>
                        {{ $course['name'] }}
                    </h3>


                    <p>
                        {{ $course['description'] }}
                    </p>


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

                        <span class="course-status full">
                            Kelas penuh
                        </span>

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


{{-- =====================================
     TENTANG KURSUSKU
===================================== --}}

<section class="about section" id="tentang">

    <div class="container">

        <div class="about-wrapper">


            <div class="about-left">

                <span class="eyebrow">
                    ABOUT KURSUSKU
                </span>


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

                    <h3>
                        Learn Something New
                    </h3>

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

                    <span>
                        Grow at your own pace.
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =====================================
     KEUNGGULAN SECTION
===================================== --}}

<section class="section" id="keunggulan">

    <div class="container">

        <div class="section-heading">

            <span class="eyebrow">
                Why choose KursusKu?
            </span>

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

                <div class="course-icon">
                    ✦
                </div>

                <h3>
                    Belajar Fleksibel
                </h3>

                <p>
                    Kamu bisa mengenal dan memilih program kursus sesuai
                    kebutuhan dan waktu belajarmu.
                </p>

            </article>


            <article class="course-card">

                <div class="course-icon">
                    &lt;/&gt;
                </div>

                <h3>
                    Materi Digital
                </h3>

                <p>
                    Kembangkan kemampuan teknologi dan keterampilan digital
                    melalui pilihan program yang tersedia.
                </p>

            </article>


            <article class="course-card">

                <div class="course-icon">
                    ♡
                </div>

                <h3>
                    Informasi Transparan
                </h3>

                <p>
                    Lihat informasi biaya, kuota, dan ketersediaan kursus
                    sebelum melakukan pendaftaran.
                </p>

            </article>


        </div>

    </div>

</section>

@endsection
