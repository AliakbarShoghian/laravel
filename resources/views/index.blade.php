<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت درخواست امداد خودرو - Bootstrap</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    <style>
        /* استایل سفارشی برای نقشه */
        #map {
            height: 400px;
            width: 100%;
            border-radius: 0.375rem; /* معادل .rounded در بوت‌استرپ */
            border: 1px solid #dee2e6; /* معادل .border در بوت‌استرپ */
        }

        body {
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 30px;
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>

<div class="container">
    <header class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
        <h1 class="h3 mb-0 text-primary">ثبت درخواست امداد خودرو</h1>
        <a href="{{route('Show.index')}}" class="btn btn-outline-primary">مشاهده درخواست‌ها</a>
    </header>

    <form id="rescue-form" action="{{ route('requests.store') }}" method="POST">
    @csrf <!-- توکن امنیتی CSRF لاراول -->

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="first-name" class="form-label">نام</label>
                <input type="text" class="form-control" id="first-name" name="first_name" required>
            </div>
            <div class="col-md-6">
                <label for="last-name" class="form-label">نام خانوادگی</label>
                <input type="text" class="form-control" id="last-name" name="last_name" required>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="email" class="form-label">ایمیل</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="col-md-6">
                <label for="phone" class="form-label">شماره تلفن</label>
                <input type="tel" class="form-control" id="phone" name="phone" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">موقعیت خود را روی نقشه مشخص کنید</label>
            <div id="map"></div>
            <!-- این فیلدهای مخفی مقادیر نقشه را نگه می‌دارند -->
            <input type="hidden" id="latitude" name="latitude">
            <input type="hidden" id="longitude" name="longitude">
        </div>

        <button type="submit" class="btn btn-success btn-lg w-100">ثبت درخواست</button>
    </form>
    <!-- highlight-end -->
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

<!-- Custom JS -->
<script src="{{asset('js/script.js')}}"></script>
</body>
</html>
