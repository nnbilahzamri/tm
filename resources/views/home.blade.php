@extends('layouts.app')

@section('title', 'Home - Information Categories')

@section('content')
<section class="py-5">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h1 class="display-5 fw-bold" style="color: #1800ad;">GUIDELINE ON CONSEQUENCE MANAGEMENT FOR NETWORK CONTRACTORS (NeC)</h1>
                <p class="text-muted">Select a category to view detailed information</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Extreme -->
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('extreme') }}" class="info-container">
                    <div class="info-icon bg-extreme">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M12 2L1 21h22L12 2zm0 3.99L19.53 19H4.47L12 5.99zM11 16h2v2h-2zm0-6h2v4h-2z"/></svg>
                    </div>
                    <span class="category-badge bg-extreme">EXTREME</span>
                    <h3 class="info-title">Extreme Category</h3>
                    <p class="info-description">Critical and severe cases requiring immediate attention and highest priority action with significant impact.</p>
                </a>
            </div>

            <!-- High -->
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('high') }}" class="info-container">
                    <div class="info-icon bg-high">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
                    </div>
                    <span class="category-badge bg-high">HIGH</span>
                    <h3 class="info-title">High Priority Category</h3>
                    <p class="info-description">Important matters that demand urgent response and careful consideration with substantial consequences for all parties.</p>
                </a>
            </div>

            <!-- Major -->
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('major') }}" class="info-container">
                    <div class="info-icon bg-major">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M11 15h2v2h-2zm0-8h2v6h-2zm1-5C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                    </div>
                    <span class="category-badge bg-major">MAJOR</span>
                    <h3 class="info-title">Major Category</h3>
                    <p class="info-description">Significant issues that require timely resolution and proper documentation with moderate to high impact levels.</p>
                </a>
            </div>

            <!-- Minor High -->
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('minor-high') }}" class="info-container">
                    <div class="info-icon bg-minor-high">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    </div>
                    <span class="category-badge bg-minor-high">MINOR HIGH</span>
                    <h3 class="info-title">Minor High Category</h3>
                    <p class="info-description">Moderate level concerns that need attention within reasonable timeframe with manageable scope and impact.</p>
                </a>
            </div>

            <!-- Minor Low -->
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('minor-low') }}" class="info-container">
                    <div class="info-icon bg-minor-low">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M19 13H5v-2h14v2z"/></svg>
                    </div>
                    <span class="category-badge bg-minor-low">MINOR LOW</span>
                    <h3 class="info-title">Minor Low Category</h3>
                    <p class="info-description">Low priority items that can be addressed with standard procedures and minimal urgency required.</p>
                </a>
            </div>

            <!-- Penalty -->
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('penalty') }}" class="info-container">
                    <div class="info-icon bg-penalty">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"><path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/></svg>
                    </div>
                    <span class="category-badge bg-penalty">PENALTY</span>
                    <h3 class="info-title">Penalty Information</h3>
                    <p class="info-description">Complete overview of penalties, sanctions, and consequences applicable to various violation categories and types.</p>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection