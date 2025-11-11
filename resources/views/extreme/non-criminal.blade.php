@extends('layouts.app')
@section('title', 'Non-Criminal Violations')
@section('content')
<div class="page-header">
    <div class="container-fluid">
        <h1 class="display-5 fw-bold mb-0">Non-Criminal Violations</h1>
        <p class="mb-0">Severe non-criminal breaches and regulatory violations</p>
    </div>
</div>
<section class="py-5">
    <div class="container-fluid">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/4.png') }}" alt="Mencemarkan Nama">
                </div>
                <h3 class="mb-3">Mencemarkan Nama</h3>
                <p>Insiden tular boleh menjejaskan reputasi TM.</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/3.png') }}" alt="Kecuaian">
                </div>
                <h3 class="mb-3">Kecuaian</h3>
                <p>Tindakan cuai yang mengakibatkan kecederaan atau kerugian kepada pihak lain</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/2.png') }}" alt="Pelanggaran Kontrak">
                </div>
                <h3 class="mb-3">Pelanggaran Kontrak</h3>
                <p>Risiko undang-undang dan kewangan akibat pelanggaran kontrak.</p>
            </div>
        </div>
        
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="info-icon">
                    <img src="{{ asset('images/1.png') }}" alt="MSQOS">
                </div>
                <h3 class="mb-3">Ketidakpatuhan MSQOS</h3>
                <p>Ketidakpatuhan terhadap piawaian MSQoS yang ditetapkan oleh MCMC dan TM.</p>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="{{ route('extreme') }}" class="btn btn-lg" style="background-color: #1800ad; color: white;">← Back to Extreme</a>
        </div>
    </div>
</section>
@endsection