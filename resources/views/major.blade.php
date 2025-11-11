@extends('layouts.app')

@section('title', 'Major Category')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <h1 class="display-5 fw-bold mb-0">Major Category</h1>
        <p class="mb-0">Significant issues requiring timely resolution</p>
    </div>
</div>

<section class="py-4">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/23.png') }}" alt="Peraturan Keselamatan">
                    </div>
                    <h3 class="info-title">Melaksanakan Kerja Tidak Mengikut Spesifikasi Kerja Atau Proses Yang Diperlukan</h3>
                    <p class="info-description">Kerja ikut spek, bukan ikut selera. Kualiti jadi, semua puas hati!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/24.png') }}" alt="Kegagalan Servis">
                    </div>
                    <h3 class="info-title">Penglibatan Pekerja Asing Tanpa Permit Kerja Yang Sah Dan Pengakuan TM</h3>
                    <p class="info-description">Pekerja asing tanpa permit = masalah besar esok. Pastikan semua sah!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/22.png') }}" alt="Menyiapkan Kerja">
                    </div>
                    <h3 class="info-title">Penggunaan Logo dan Tanda Dagangan TM Tanpa Kebenaran</h3>
                    <p class="info-description">Logo TM bukan hak milik peribadi. Guna tanpa izin = salah undang-undang!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/20.png') }}" alt="Prestasi Kerja">
                    </div>
                    <h3 class="info-title">Tidak sanggup menerima pesanan kerja (Impak kepada Pelanggan & TM)</h3>
                    <p class="info-description">Tolak kerja = tolak tanggungjawab. Komitmen kontraktor mesti kukuh!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/21.png') }}" alt="Barangan">
                    </div>
                    <h3 class="info-title">Membenarkan Kakitangan yang Tidak Berdaftar/Tidak Dibenarkan Menjalankan Kerja</h3>
                    <p class="info-description">Hanya yang berdaftar boleh bekerja. Keselamatan kerja tanggungjawab bersama!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/26.png') }}" alt="Pelaksaan Kerja">
                    </div>
                    <h3 class="info-title">Kerosakan / Kehilangan Harta Benda TM</h3>
                    <p class="info-description">Harta TM amanah anda jaga. Rosak = ganti, hilang = tanggung!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/27.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Menyimpan Barangan Milik TM Tanpa Kebenaran</h3>
                    <p class="info-description">Barangan TM milik TM, bukan milik anda. Pulangkan apabila kerja siap!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/25.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Libatkan Kakitangan TM untuk Kerja</h3>
                    <p class="info-description">Staf TM bukan staf kontrak anda. Hormat sempadan profesional!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/28.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Tidak Mengikut 'Keperluan Minimum Kakitangan/Peralatan' Seperti Dalam Kontrak</h3>
                    <p class="info-description">Kontrak bukan hiasan, tapi ikatan janji. Tunaikan syarat minima wajib!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/29.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Ketidakpatuhan kepada Proses Perolehan TM </h3>
                    <p class="info-description">Pelaksanaan kerja tambahan tanpa pesanan belian untuk arahan tapak VO: 
                        kerja tambah mesti ada PO. Tanpa dokumen = tanpa bayaran!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/30.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Penggunaan Barang / Bahan Substandard</h3>
                    <p class="info-description">Bahan murah, masalah banyak. Guna material berkualiti sahaja!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/31.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Salah Urus Bahan/Inventori</h3>
                    <p class="info-description">Urus Stok Dengan Bijak - hilang bahan, hilang kepercayaan!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/53.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Tugasan / Penyewaan Kerja Tanpa Kelulusan TM</h3>
                    <p class="info-description">Sub-kontrak tanpa kelulusan? Itu bukan kerjasama, itu adalah penyelewengan!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/33.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Kurang Ajar dengan Pelanggan </h3>
                    <p class="info-description">Pelanggan adalah raja - layanlah dengan hormat, bukan dengan kasar!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/34.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Ketidakpatuhan Terhadap Keperluan Keselamatan & Kesihatan Pekerjaan (OSH)</h3>
                    <p class="info-description">Keselamatan bukan pilihan, tapi kewajipan. Jaga nyawa, jaga masa depan!</p>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon">
                        <img src="{{ asset('images/35.png') }}" alt="Kerja">
                    </div>
                    <h3 class="info-title">Bayaran Caj Berlebihan Kepada Pelanggan (Pihak ke-3)</h3>
                    <p class="info-description">Caj lebih = khianati kepercayaan. Harga adil bina reputasi baik!</p>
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
                    <div class="info-icon" style="background-color: #ff751f;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    </div>
                    <h3 class="info-title">Penalty</h3>
                    <ul class="info-description" style="list-style: none; padding-left: 0;">
                        <li>Denda kewangan RM2,500 bagi setiap insiden + Kerugian sebenar (jika ada) + 10 Demerit, 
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