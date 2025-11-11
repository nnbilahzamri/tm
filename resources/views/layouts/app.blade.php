<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title', 'Information System')</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/vendor.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&family=Open+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

    <style>
        .info-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
            text-align: center;
        }
        .info-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }
        .info-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 8px;
        }
        .info-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .info-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: #1800ad;
        }
        .info-description {
            font-size: 0.9rem;
            color: #666;
            margin: 0;
        }
        .bg-extreme { background-color: #a2101eff !important; }
        .bg-high { background-color: #d45a0fff !important; }
        .bg-major { background-color: #ebb105ff !important; }
        .bg-minor-high { background-color: #f0e742ff !important; }
        .bg-minor-low { background-color: #b9118cff !important; }
        .bg-penalty { background-color: #db0e0eff !important; }
        
        .category-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            color: white;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 0.85rem;
        }
        
        @media (max-width: 768px) {
            .info-container {
                padding: 15px;
            }
            .info-title {
                font-size: 1rem;
            }
            .info-description {
                font-size: 0.85rem;
            }
        }
        
        .page-header {
            background-color: #ff751f;
            color: #ffffffff;
            padding: 30px 0;
            margin-bottom: 30px;
            text-align: center;
        }
        .page-header h1,
        .page-header .h1 {
            color: #1800ad !important;
            font-weight: bold !important;
        }
        
        .non-clickable {
            cursor: default;
        }
        .non-clickable:hover {
            transform: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <header>
        <div class="container-fluid">
            <div class="row py-3 border-bottom">
                <div class="col-sm-4 col-lg-3 text-center text-sm-start">
                    <div class="main-logo">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('images/logo.png') }}" alt="logo" class="img-fluid">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @yield('content')

    <footer class="py-5 mt-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">© 2025 TM. Created by NAI | All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/jquery-1.11.0.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
    <script src="{{ asset('js/plugins.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>