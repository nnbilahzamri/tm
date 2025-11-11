@extends('layouts.app')

@section('title', 'Penalty Information')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <h1 class="display-5 fw-bold mb-0">Penalty Information</h1>
        <p class="mb-0">Complete overview of penalties and sanctions</p>
    </div>
</div>

<section class="py-4">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon bg-penalty">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                    </div>
                    <h3 class="info-title">Extreme Category Penalties</h3>
                    <ul class="info-description" style="list-style: none; padding-left: 0;">
                        <li>1.	Penggantungan kontrak terlibat sekurang-kurangnya 6 bulan</li>
                        <li>2.	Penamatan kontrak terlibat</li>
                        <li>3.	Penggantungan syarikat daripada menyertai sebarang aktiviti perolehan baharu sekurangkurangnya 6 bulan</li>
                        <li>4.	Denda kewangan RM10,000 + Kerugian sebenar (jika ada) + 30 Demerit, dan/atau Surat Amaran</li>
                    </ul>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon bg-penalty">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/></svg>
                    </div>
                    <h3 class="info-title">High Category Penalties</h3>
                    <ul class="info-description" style="list-style: none; padding-left: 0;">
                        <li>1.	Penggantungan kontrak terlibat sekurang-kurangnya 3 bulan</li>
                        <li>2.	Penggantungan syarikat daripada menyertai sebarang aktiviti perolehan baharu sekurang-kurangnya 3 bulan</li>
                        <li>3.	Denda kewangan RM5,000 + Kerugian sebenar (jika ada) + 20 Demerit, dan/atau Surat Amaran</li>
                    </ul>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon bg-penalty">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14z"/></svg>
                    </div>
                    <h3 class="info-title">Major Category Penalties</h3>
                    <ul class="info-description" style="list-style: none; padding-left: 0;">
                        <li>Denda kewangan RM2,500 bagi setiap insiden + Kerugian sebenar (jika ada) + 10 Demerit, 
                            dan/atau Surat Amaran / Peringatan, dan/atau SWO (terpakai bagi ketidakpatuhan OSH)</li>
                    </ul>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon bg-penalty">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                    </div>
                    <h3 class="info-title">Minor High Category Penalties</h3>
                    <ul class="info-description" style="list-style: none; padding-left: 0;">
                        <li>Denda kewangan RM250 bagi setiap insiden + 3 Demerit, 
                            dan/atau Surat Amaran / Peringatan, dan/atau SWO (terpakai bagi ketidakpatuhan OSH)</li>
                    </ul>
                </div>
            </div>

            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon bg-penalty">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                    </div>
                    <h3 class="info-title">Minor Low Category Penalties</h3>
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