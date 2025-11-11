@extends('layouts.app')
@section('title', 'Criminal Offenses')
@section('content')
<div class="page-header">
    <div class="container-fluid">
        <h1 class="display-5 fw-bold mb-0">Criminal Offenses</h1>
        <p class="mb-0">Comprehensive details on criminal activities</p>
    </div>
</div>
<section class="py-5">
    <div class="container-fluid">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/9.png') }}" alt="Penipuan">
                </div>
                <h3 class="mb-3">Penipuan</h3>
                <p>Kontraktor tidak dibenarkan membuat laporan kerja palsu</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/10.png') }}" alt="Pemalsuan">
                </div>
                <h3 class="mb-3">Pemalsuan</h3>
                <p>Kontraktor tidak boleh tiru atau palsukan tandatangan / dokumen rasmi TM</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/11.png') }}" alt="Kecurian Asset">
                </div>
                <h3 class="mb-3">Kecurian Asset TM</h3>
                <p>Kontraktor dilarang mencuri, membakar, atau merosakkan kabel dan aset milik TM.</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/12.png') }}" alt="Penyalahgunaan">
                </div>
                <h3 class="mb-3">Penyalahgunaan Dadah</h3>
                <p>Kontraktor tidak boleh bawa, guna dadah, atau buat jenayah semasa kerja.</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/8.png') }}" alt="Vandalisme">
                </div>
                <h3 class="mb-3">Vandalisme</h3>
                <p>Kontraktor tidak dibenarkan merosakkan kemudahan atau peralatan TM
-	Penceroboh: tidak boleh memasuki kawasan TM / membuka (manhole) tanpa kebenaran.
</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/6.png') }}" alt="PDPA">
                </div>
                <h3 class="mb-3">PDPA</h3>
                <p>Perlu jaga data dan tak boleh dedah atau ubah maklumat tanpa izin.</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/5.png') }}" alt="OSH">
                </div>
                <h3 class="mb-3">OSH</h3>
                <p>Mesti ikut peraturan keselamatan TM untuk elak kemalangan atau kematian.</p>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="{{ route('extreme') }}" class="btn btn-lg" style="background-color: #1800ad; color: white;">← Back to Extreme</a>
        </div>
    </div>
</section>
@endsection