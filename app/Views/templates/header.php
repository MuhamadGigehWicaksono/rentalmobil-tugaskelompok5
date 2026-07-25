<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Rental Mobil') ?> - RentCar</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="<?= base_url('css/style.css') ?>"
    >

    <link rel="icon" href="data:,">
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top py-3">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>">
            Rent<span>Car</span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navMain"
            aria-controls="navMain"
            aria-expanded="false"
            aria-label="Buka navigasi"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a
                        class="nav-link <?= (current_url() === base_url('/') || current_url() === base_url()) ? 'active' : '' ?>"
                        href="<?= site_url('/') ?>"
                    >
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="btn btn-brand btn-sm px-3"
                        href="<?= site_url('mobil') ?>"
                    >
                        Kelola Data
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
