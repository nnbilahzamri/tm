@extends('layouts.app')

@section('title', 'Extreme Category')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <h1 class="display-5 fw-bold mb-0">Extreme Category</h1>
        <p class="mb-0">Critical and severe cases requiring immediate attention</p>
    </div>
</div>

<section class="py-4">
    <div class="container-fluid">
        <div class="row g-4">
            <!-- Corruption - Clickable -->
            <div class="col-12">
                <a href="{{ route('extreme.corruption') }}" class="info-container">
                    <div class="info-icon bg-extreme">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                    </div>
                    <h3 class="info-title">Corruption Cases</h3>
                    <p class="info-description">Detailed information about corruption-related violations, including bribery, embezzlement, and abuse of power for personal gain.</p>
                </a>
            </div>

            <!-- Criminal - Clickable -->
            <div class="col-12">
                <a href="{{ route('extreme.criminal') }}" class="info-container">
                    <div class="info-icon bg-extreme">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
                    </div>
                    <h3 class="info-title">Criminal Offenses</h3>
                    <p class="info-description">Comprehensive details on criminal activities, felonies, and serious legal violations that warrant immediate intervention and prosecution.</p>
                </a>
            </div>

            <!-- Non-Criminal - Clickable -->
            <div class="col-12">
                <a href="{{ route('extreme.non-criminal') }}" class="info-container">
                    <div class="info-icon bg-extreme">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M11 15h2v2h-2v-2zm0-8h2v6h-2V7zm.99-5C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"/></svg>
                    </div>
                    <h3 class="info-title">Non-Criminal Violations</h3>
                    <p class="info-description">Information about severe non-criminal breaches, regulatory violations, and serious policy infractions requiring administrative action and remediation.</p>
                </a>
            </div>

            <!-- Additional Category - Non-Clickable -->
            <div class="col-12">
                <div class="info-container non-clickable">
                    <div class="info-icon" style="background-color: #ff751f;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    </div>
                    <h3 class="info-title" style="color: #1800ad;">Penalty</h3>
                    <ul class="info-description" style="list-style: none; padding-left: 0;">
                        <li>-	Penggantungan kontrak terlibat sekurang-kurangnya 6 bulan</li>
                        <li>-	Penamatan kontrak terlibat</li>
                        <li>-	Penggantungan syarikat daripada menyertai sebarang aktiviti perolehan baharu sekurangkurangnya 6 bulan</li>
                        <li>-	Denda kewangan RM10,000 + Kerugian sebenar (jika ada) + 30 Demerit, dan/atau Surat Amaran</li>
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