@extends('layouts.app')

@section('title', 'Minor High Category')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <h1 class="display-5 fw-bold mb-0">Minor High Category</h1>
        <p class="mb-0">Moderate level concerns requiring attention</p>
    </div>
</div>

<section class="py-4">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/43.png') }}" alt="Peraturan Keselamatan">
                    </div>
                    <h3 class="info-title">Penglibatan Staf Tanpa Sijil Bertauliah</h3>
                    <p class="info-description">Kerja dilakukan oleh staf tidak bertauliah (tiada sijil sah TM)</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/44.png') }}" alt="Kegagalan Servis">
                    </div>
                    <h3 class="info-title">Kegagalan Mengemaskini Maklumat kepada TM</h3>
                    <p class="info-description">Gagal mengemaskini maklumat staf dalam sistem atau secara manual</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/45.png') }}" alt="Menyiapkan Kerja">
                    </div>
                    <h3 class="info-title">Kualiti Kerja Tidak Mengikut Piawaian</h3>
                    <p class="info-description">Hasil kerja tidak mencapai piawaian TM atau tidak hadir untuk pemasangan</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/46.png') }}" alt="Prestasi Kerja">
                    </div>
                    <h3 class="info-title">Penyalahgunaan Sistem dan Peranti Sokongan TM</h3>
                    <p class="info-description">Penyalahgunaan tanpa sebab munasabah.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/47.png') }}" alt="Barangan">
                    </div>
                    <h3 class="info-title">Salah Laku (Bukan Jenayah)</h3>
                    <p class="info-description">Salah laku yang melanggar peraturan kerja tetapi tidak melibatkan jenayah.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/36.png') }}" alt="Pelaksaan Kerja">
                    </div>
                    <h3 class="info-title">Kegagalan Memulangkan Barangan Selepas Kerja Selesai</h3>
                    <p class="info-description">Tidak memulangkan barangan selepas kerja disiapkan seperti dalam peraturan.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/49.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Kegagalan Kemas Kini Pertukaran Kabel</h3>
                    <p class="info-description">Tidak memberi maklum balas atau kemas kini berkaitan pertukaran kabel.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/50.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Kelewatan Mengemukakan WOC dan Dokumen Tuntutan</h3>
                    <p class="info-description">Gagal menyerahkan laporan siap kerja (WOC) atau dokumen tuntutan dalam 7 hari selepas kerja siap.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/48.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Gagal Menjaga Kebersihan Tapak Kerja</h3>
                    <p class="info-description">Tidak memastikan kebersihan di kabinet, SDF, MPOC, FTTS & FTTO selepas kerja selesai.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/51.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Kegagalan Mengemukakan /Melengkapkan Laporan</h3>
                    <p class="info-description">Tidak menghantar atau melengkapkan laporan seperti yang ditetapkan dalam SLA atau kontrak</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/52.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Tidak Mengeluarkan Resit Rasmi kepada Pelanggan </h3>
                    <p class="info-description"></p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/31.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Ketidakpatuhan Terhadap Pengurusan Stor</h3>
                    <p class="info-description"></p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/53.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Kelewatan Mengemaskini Status Selesai / Pemulangan Dalam Sistem</h3>
                    <p class="info-description">Tidak mengemas kini status dalam eWOMS, VPRIME, SLIMS, ePTW, Mobile Apps, TULIP, TMForce.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/54.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Kelewatan Mengemukakan Dokumentasi Projek</h3>
                    <p class="info-description">Kelewatan menyerahkan dokumentasi projek seperti kehendak kontrak.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/55.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Ketidakpatuhan Terhadap Keperluan Keselamatan & Kesihatan Pekerjaan (OSH)</h3>
                    <p class="info-description"></p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/56.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Komitmen Rendah Kontraktor & Kurang Komunikasi dengan TM</h3>
                    <p class="info-description">Kurang kerjasama dan komunikasi tidak berkesan antara kontraktor dan TM.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/57.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Penglibatan Staf Tanpa Sijil Luaran yang Sah</h3>
                    <p class="info-description">Melibatkan staf tanpa pensijilan luaran yang sah seperti CA atau NIOSH.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/58.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Ketidakpatuhan Terhadap Keperluan Latihan</h3>
                    <p class="info-description">Gagal menghadiri atau melengkapkan latihan wajib yang ditetapkan oleh TM.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/59.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Ketidakpatuhan Terhadap Cadangan Teknikal / Smart Planning Tool (SPT)</h3>
                    <p class="info-description">Tidak mematuhi cadangan teknikal atau keperluan dalam sistem SPT.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/60.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Penyalahgunaan Barangan TM dan Caj kepada Pelanggan</h3>
                    <p class="info-description">Menggunakan barangan TM untuk tujuan tidak dibenarkan dan mengenakan caj kepada pelanggan pihak ketiga.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon" style="background-color: #ff751f;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    </div>
                    <h3 class="info-title">Penalty</h3>
                    <ul class="info-description" style="list-style: none; padding-left: 0;">
                        <li>Denda kewangan RM250 bagi setiap insiden + 3 Demerit, 
                            dan/atau Surat Amaran / Peringatan, dan/atau SWO (terpakai bagi ketidakpatuhan OSH)</li>
                    </ul>
                </div>
            </div>
        </div>


        <div class="row mt-4">
            <div class="col-12">
                <a href="{{ route('home') }}" class="btn btn-lg" style="background-color: #1800ad; color: white;">
                    ← Back to Categories
                </a>
            </div>
        </div>
    </div>
</section>
@endsection