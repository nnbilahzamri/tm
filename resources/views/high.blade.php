@extends('layouts.app')

@section('title', 'High Priority Category')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <h1 class="display-5 fw-bold mb-0">High Priority Category</h1>
        <p class="mb-0"></p>
    </div>
</div>

<section class="py-4">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/36.png') }}" alt="Peraturan Keselamatan">
                    </div>
                    <h3 class="info-title">Gagal Mematuhi Peraturan Keselamatan</h3>
                    <p class="info-description">Semua pihak mesti mengikuti peraturan keselamatan untuk elak kecederaan di tempat kerja.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/37.png') }}" alt="Kegagalan Servis">
                    </div>
                    <h3 class="info-title">Gagal Memastikan Servis Tidak Terganggu</h3>
                    <p class="info-description">Pastikan servis pelanggan tidak terganggu dan kualitinya sentiasa baik dan memuaskan</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/38.png') }}" alt="Menyiapkan Kerja">
                    </div>
                    <h3 class="info-title">Tidak Menyiapkan Kerja dalam Tempoh Ditetapkan</h3>
                    <p class="info-description">Siapkan semua kerja mengikut jadual dan syarat yang telah ditetapkan untuk elak LOA ditarik balik.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/39.png') }}" alt="Prestasi Kerja">
                    </div>
                    <h3 class="info-title">Prestasi Kerja</h3>
                    <p class="info-description">Kontraktor mesti capai prestasi minimum, cukup tenaga kerja dan penuhi semua syarat kontrak.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/40.png') }}" alt="Barangan">
                    </div>
                    <h3 class="info-title">Barangan Tidak Diurus dengan Baik</h3>
                    <p class="info-description">Pastikan bahan dan stok diurus dengan baik, mencukupi, tidak rosak dan hanya untuk projek TM</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/41.png') }}" alt="Pelaksaan Kerja">
                    </div>
                    <h3 class="info-title">Pelaksanaan Kerja</h3>
                    <p class="info-description">Laksanakan kerja hanya selepas terima Purchase Order (PO) atau dokumen sah dari TM.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/42.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Tidak Melakukan Kerja dengan Berhemah</h3>
                    <p class="info-description">Lakukan semua tindakan dengan berhemah untuk elak isu yang jejaskan imej TM.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/43.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Tidak Menghantar Laporan pada Masa yang Ditetapkan</h3>
                    <p class="info-description">Kontraktor mesti tunjuk komitmen tinggi, hantar laporan tepat masa dan beri kerjasama kepada TM.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon" style="background-color: #ff751f;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    </div>
                    <h3 class="info-title">Penalty</h3>
                    <ul class="info-description" style="list-style: none; padding-left: 0;">
                        <li>1.	Penggantungan kontrak terlibat sekurang-kurangnya 3 bulan</li>
                        <li>2.	Penggantungan syarikat daripada menyertai sebarang aktiviti perolehan baharu sekurang-kurangnya 3 bulan</li>
                        <li>3.	Denda kewangan RM5,000 + Kerugian sebenar (jika ada) + 20 Demerit, dan/atau Surat Amaran</li>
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