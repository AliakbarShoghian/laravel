{{-- resources/views/requests.blade.php --}}

    <!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لیست درخواست‌های امداد</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f8f9fa; }
        .container {
            margin-top: 30px;
            max-width: 900px;
        }
        .card-header strong {
            color: #0d6efd; /* Bootstrap primary color */
        }
    </style>
</head>
<body>

<div class="container">
    <header class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom bg-white p-3 rounded-top">
        <h1 class="h3 mb-0">لیست درخواست‌های امداد</h1>
        <a href="{{ url('/') }}" class="btn btn-primary">ثبت درخواست جدید</a>
    </header>

    {{-- نمایش پیام موفقیت پس از ثبت --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- حلقه برای نمایش هر درخواست --}}
<!-- highlight-start -->
    @forelse ($requests as $request)
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>درخواست‌دهنده: {{ $request->first_name }} {{ $request->last_name }}</strong>
            </div>
            <div class="card-body">
                <p class="card-text mb-1"><strong>ایمیل:</strong> {{ $request->email }}</p>
                <p class="card-text"><strong>شماره تلفن:</strong> {{ $request->phone }}</p>

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="https://www.google.com/maps?q={{ $request->latitude }},{{ $request->longitude }}" class="btn btn-sm btn-outline-success" target="_blank">
                        نمایش موقعیت روی نقشه
                    </a>
                    <small class="text-muted">
                        زمان ثبت: {{ $request->created_at->format('Y/m/d - H:i') }}
                    </small>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center">
            <p class="mb-0">در حال حاضر هیچ درخواستی برای نمایش وجود ندارد.</p>
        </div>
@endforelse
<!-- highlight-end -->

</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
