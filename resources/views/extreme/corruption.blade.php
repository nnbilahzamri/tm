@extends('layouts.app')
@section('title', 'Corruption Cases')
@section('content')
<div class="page-header">
    <div class="container-fluid">
        <h1 class="display-5 fw-bold mb-0">Corruption Cases</h1>
        <p class="mb-0">Detailed information about corruption violations</p>
    </div>
</div>
<section class="py-5">
    <div class="container-fluid">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/13.png') }}" alt="Rasuah Icon">
                </div>
                <h3 class="mb-3">Rasuah</h3>
                <p>Rasuah memusnahkan integriti - jangan jual maruah dengan wang haram!</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/1.png') }}" alt="Penyelewengan Icon">
                </div>
                <h3 class="mb-3">Penyelewengan</h3>
                <p>Curi wang syarikat = curi masa depan sendiri. Jangan khianat!</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/2.png') }}" alt="Persekongkolan Icon">
                </div>
                <h3 class="mb-3">Persekongkolan</h3>
                <p>Komplot tender = jalan pintas ke penjara. Main cantik, main jujur!</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/16.png') }}" alt="Penyalahgunaan Icon">
                </div>
                <h3 class="mb-3">Penyalahgunaan kuasa/jawatan</h3>
                <p>Kuasa untuk berkhidmat, bukan untuk menipu. Guna tanggungjawab dengan amanah!</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/6.png') }}" alt="Tuntutan Palsu Icon">
                </div>
                <h3 class="mb-3">Tuntutan palsu</h3>
                <p>Tuntutan palsu hari ini, akan kehilangan kepercayaan selamanya. Jujur itu jimat!</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/18.png') }}" alt="Pendedahan Icon">
                </div>
                <h3 class="mb-3">Pendedahan maklumat sulit tanpa kebenaran</h3>
                <p>Rahsia syarikat bukan gosip kedai kopi. Jaga amanah, jaga kerja!</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/19.png') }}" alt="Pertentangan Icon">
                </div>
                <h3 class="mb-3">Pertentangan kepentingan</h3>
                <p>Kepentingan peribadi vs profesional - pilih yang betul, bukan yang untung!</p>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="{{ route('extreme') }}" class="btn btn-lg" style="background-color: #1800ad; color: white;">← Back to Extreme</a>
        </div>
    </div>
</section>
@endsection