<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Rental Mobil') ?> - RentCar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="data:,">
    <style>
        :root {
            --brand: #ff6a3d;
            --brand-dark: #e5502a;
            --ink: #1a1d23;
            --ink-soft: #5b616e;
            --bg-soft: #f6f7fb;
        }
        * { font-family: 'Poppins', sans-serif; }
        body { background: var(--bg-soft); color: var(--ink); }
        .navbar { background: #fff; box-shadow: 0 2px 12px rgba(0,0,0,.05); }
        .navbar-brand { font-weight: 800; color: var(--ink) !important; letter-spacing: -.5px; }
        .navbar-brand span { color: var(--brand); }
        .nav-link { font-weight: 500; color: var(--ink-soft) !important; }
        .nav-link.active, .nav-link:hover { color: var(--brand) !important; }
        .btn-brand { background: var(--brand); border-color: var(--brand); color: #fff; font-weight: 600; }
        .btn-brand:hover { background: var(--brand-dark); border-color: var(--brand-dark); color: #fff; }
        .btn-outline-brand { border: 1.5px solid var(--brand); color: var(--brand); font-weight: 600; }
        .btn-outline-brand:hover { background: var(--brand); color: #fff; }
        .hero {
            background: linear-gradient(120deg, #1a1d23 0%, #2b2f3a 100%);
            color: #fff;
            border-radius: 0 0 32px 32px;
        }
        .hero h1 { font-weight: 800; letter-spacing: -1px; }
        .card-mobil { border: none; border-radius: 18px; overflow: hidden; box-shadow: 0 4px 20px rgba(20,20,40,.06); transition: transform .15s ease, box-shadow .15s ease; height: 100%; }
        .card-mobil:hover { transform: translateY(-4px); box-shadow: 0 10px 28px rgba(20,20,40,.12); }
        .car-photo { height: 190px; object-fit: cover; width: 100%; background: #eef0f4; }
        .badge-status { font-weight: 600; padding: .45em .9em; border-radius: 50px; }
        .badge-tersedia { background: #e5f7ee; color: #1c9a5b; }
        .badge-disewa { background: #fdeceb; color: var(--brand-dark); }
        .price-tag { color: var(--brand); font-weight: 800; }
        .section-title { font-weight: 800; letter-spacing: -.5px; }
        .stat-card { border-radius: 18px; border: none; box-shadow: 0 4px 20px rgba(20,20,40,.06); }
        .table-admin thead { background: #1a1d23; color: #fff; }
        .table-admin td, .table-admin th { vertical-align: middle; }
        footer { background: #1a1d23; color: #a7abb5; }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(255,106,61,.15); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top py-3">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>">Rent<span>Car</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link <?= (current_url() === base_url('/') || current_url() === base_url()) ? 'active' : '' ?>" href="<?= site_url('/') ?>">Beranda</a></li>
                <li class="nav-item">
                    <a class="btn btn-brand btn-sm px-3" href="<?= site_url('mobil') ?>">Kelola Data (Admin)</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
