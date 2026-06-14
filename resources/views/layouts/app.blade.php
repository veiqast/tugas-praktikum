<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Data Dosen')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(180deg, #f4f8ff 0%, #eef3f9 100%);
            min-height: 100vh;
            color: #1f2d3d;
        }

        .hero-section {
            background: linear-gradient(135deg, #0d6efd, #3d8bfd);
            color: #fff;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 18px 45px rgba(13, 110, 253, 0.18);
        }

        .stat-card,
        .detail-card,
        .table-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #0d6efd;
        }

        .table thead th {
            background-color: #eaf2ff;
            color: #18406b;
            border-bottom: 0;
        }

        .badge-bidang {
            background-color: #dbeafe;
            color: #1d4ed8;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
