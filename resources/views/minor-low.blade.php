@extends('layouts.app')

@section('title', 'Minor Low Category')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <h1 class="display-5 fw-bold mb-0">Minor Low Category</h1>
        <p class="mb-0">Low priority items with standard procedures</p>
    </div>
</div>

<section class="py-4">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/61.png') }}" alt="Peraturan Keselamatan">
                    </div>
                    <h3 class="info-title">Letak Kenderaan Tidak Mengikut Peraturan</h3>
                    <p class="info-description">Meletakkan kenderaan secara tidak wajar di kawasan kerja atau premis TM.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/62.png') }}" alt="Kegagalan Servis">
                    </div>
                    <h3 class="info-title">Tidak Memakai Uniform atau ID dengan Betul</h3>
                    <p class="info-description">Tidak memakai uniform rasmi atau gagal mempamerkan ID semasa bertugas.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/63.png') }}" alt="Kegagalan Servis">
                    </div>
                    <h3 class="info-title">Gagal Membuat Laporan Polis atas Kehilangan / Kecurian ID</h3>
                    <p class="info-description">Tidak membuat laporan polis apabila ID hilang atau dicuri.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/64.png') }}" alt="Kegagalan Servis">
                    </div>
                    <h3 class="info-title">Menukar Nombor Telefon Tanpa Memaklumkan TM</h3>
                    <p class="info-description">Gagal memaklumkan pertukaran nombor telefon kepada TM dalam tempoh ditetapkan.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/65.png') }}" alt="Kegagalan Servis">
                    </div>
                    <h3 class="info-title">Kurang Komunikasi oleh Staf</h3>
                    <p class="info-description">Tidak menghadiri sesi yang dianjurkan TM
                         (taklimat, mesyuarat, perbincangan, roll call, dan sebagainya).</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/66.png') }}" alt="Kegagalan Servis">
                    </div>
                    <h3 class="info-title">Penampilan / Etika Diri / Kebersihan Diri & Kenderaan yang Tidak Teratur</h3>
                    <p class="info-description">Penampilan diri, pakaian, atau kebersihan tidak mematuhi standard profesional TM.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/67.png') }}" alt="Kegagalan Servis">
                    </div>
                    <h3 class="info-title">Ketidakpatuhan terhadap VISE</h3>
                    <p class="info-description">Tidak mematuhi garis panduan atau prosedur VISE yang ditetapkan TM.</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/68.png') }}" alt="Kegagalan Servis">
                    </div>
                    <h3 class="info-title">Ketidakpatuhan OSH (Keselamatan dan Kesihatan Pekerjaan)</h3>
                    <p class="info-description">Tidak menggunakan PPE (Personal Protective Equipment) 
                        seperti topi keselamatan, kasut keselamatan, but Wellington, atau vest pantul Cahaya</p>
                </div>
            </div>


            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon" style="background-color: #ff751f;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    </div>
                    <h3 class="info-title">Penalty</h3>
                    <ul class="info-description" style="list-style: none; padding-left: 0;">
                        <li>Denda kewangan RM50 bagi setiap insiden + 1 Demerit, 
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