<?php
$title = "TENTANG KAMI";
?>
<div class="about-content">
<section class="about-hero mb-4">
    <div class="about-hero-heart">
        <svg xmlns="http://www.w3.org/2000/svg"
             width="32"
             height="32"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">
            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
        </svg>
    </div>
    <h1 class="about-hero-title">
        <?= $title; ?>
    </h1>
    <p class="about-hero-subtitle">
        Website ini merupakan bagian dari pembelajaran pada
        Program Studi Teknik Informatika, Universitas Islam Madura.
    </p>
</section>
    <section class="about-info-card mb-4">

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">

            <div class="d-flex align-items-center gap-3">
                <div class="about-icon">
                    &lt; / &gt;
                </div>
                <h2 class="about-section-title">
                    Tentang Website Web Dasar
                </h2>
            </div>
            <span class="about-label">
                ♥ Media Pembelajaran
            </span>
        </div>
        <p class="about-text mb-3">
            <strong>Web Dasar</strong> dikembangkan sebagai sarana
            praktik dan pembelajaran pembuatan antarmuka website
            yang sederhana, bersih, responsif, dan mudah digunakan.

            Melalui proyek ini, mahasiswa berlatih menyusun struktur
            halaman web menggunakan HTML, CSS, JavaScript,
            serta framework Bootstrap.
        </p>
        <div class="about-note">
            <strong>Catatan Tambahan:</strong>
            [Tempat untuk deskripsi tambahan mengenai mata kuliah,
            tujuan pembelajaran, atau fitur lanjutan yang ingin
            ditampilkan di halaman ini.]
        </div>
    </section>
    <section class="row g-4">
        <div class="col-12 col-md-6">
            <article class="about-info-card h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="about-icon">
                        ▱
                    </div>
                    <h2 class="about-section-title">
                        Program Studi Teknik Informatika
                    </h2>
                </div>
                <p class="about-text mb-3">
                    Bagian akademik yang menaungi kegiatan pembelajaran
                    pengembangan web dasar serta pengelolaan data
                    mahasiswa pada website ini.
                </p>
                <div class="about-note">
                    [Informasi tambahan Program Studi Teknik Informatika,
                    seperti deskripsi bidang minat, akreditasi,
                    atau informasi resmi lainnya dapat ditambahkan di sini.]
                </div>
            </article>
        </div>
        <!-- UNIVERSITAS -->
        <div class="col-12 col-md-6">

            <article class="about-info-card h-100">

                <div class="d-flex align-items-center gap-3 mb-3">

                    <div class="about-icon">
                        ♟
                    </div>

                    <h2 class="about-section-title">
                        Universitas Islam Madura
                    </h2>

                </div>

                <p class="about-text mb-3">
                    Institusi pendidikan tinggi tempat terselenggaranya
                    kegiatan pembelajaran Program Studi Teknik Informatika.
                </p>

                <div class="about-note">

                    [Informasi profil singkat Universitas Islam Madura,
                    lokasi kampus, atau keterangan resmi institusi
                    dapat diisi sesuai data yang tersedia.]
                </div>
            </article>
    </div>
    </section>
</div>
