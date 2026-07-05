<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'iStore App'; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Font Clean Inter (Khas Apple Style) -->
    <link href="https://cdn.jsdelivr.net/npm/@fontsource/clear-sans@5.2.5/400.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/inter-ui/4.1.1/inter.css" integrity="sha512-PkJQDETCHOcbWeb8KvCs4lcn0eYrRRrlXdEWdml4HUHUXgAcdCRhv5YBJ4kGFYSg/ae2vBoTtcKsVXlLSBAc7w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f5f7;
            /* Abu-abu terang khas Apple */
            color: #1d1d1f;
        }

        .apple-navbar {
            background-color: rgba(255, 255, 255, 0.7) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .apple-card {
            background: #ffffff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.01);
        }

        .btn-apple {
            background-color: #0071e3;
            /* Biru Apple */
            color: white;
            border-radius: 20px;
            font-weight: 500;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-apple:hover {
            background-color: #0077ed;
            color: white;
        }

        .btn-apple-dark {
            background-color: #1d1d1f;
            color: white;
            border-radius: 20px;
            font-weight: 500;
            border: none;
        }

        .btn-apple-dark:hover {
            background-color: #000000;
            color: white;
        }
    </style>
</head>

<body>
    <!-- navbar -->
    <nav class="navbar navbar-expand-lg apple-navbar sticky-top navbar-light py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/'); ?>">
                <span class="fw-light">i</span>Store
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-3">
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="<?= base_url('/'); ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary" href="<?= base_url('produk'); ?>">Barang</a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('logout'); ?>" class="btn btn-apple-dark btn-sm px-3">Keluar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container my-5">
        <?= $this->renderSection('content'); ?>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>