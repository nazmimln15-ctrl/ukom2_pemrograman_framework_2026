<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - iStore</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Font Clean Inter -->
    <link href="https://cdn.jsdelivr.net/npm/@fontsource/clear-sans@5.2.5/400.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/inter-ui/4.1.1/inter.css" integrity="sha512-PkJQDETCHOcbWeb8KvCs4lcn0eYrRRrlXdEWdml4HUHUXgAcdCRhv5YBJ4kGFYSg/ae2vBoTtcKsVXlLSBAc7w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #1d1d1f;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
            padding: 20px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #d2d2d7;
            background-color: #f5f5f7;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: #0071e3;
            box-shadow: 0 0 0 4px rgba(0, 113, 227, 0.15);
        }

        .btn-apple {
            background-color: #0071e3;
            color: white;
            border-radius: 12px;
            padding: 12px;
            font-weight: 500;
            border: none;
            width: 100%;
        }

        .btn-apple:hover {
            background-color: #0077ed;
        }
    </style>
</head>

<body>

    <div class="login-box text-center">
        <h2 class="fw-bold mb-1" style="letter-spacing: -1px;">Masuk ke iStore</h2>
        <p class="text-secondary small mb-4">Tempat menyimpan barang</p>

        <!-- error -->
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger border-0 rounded-3 small py-2 text-start" role="alert">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login/auth'); ?>" method="POST">
            <?= csrf_field(); ?>
            <div class="mb-3 text-start">
                <label class="form-label small fw-medium text-secondary">Username</label>
                <input type="text" name="username" class="form-control" placeholder="masukan nama" required autocomplete="off">
            </div>
            <div class="mb-4 text-start">
                <label class="form-label small fw-medium text-secondary">Password</label>
                <input type="password" name="password" class="form-control" placeholder="masukan sandi" required>
            </div>
            <button type="submit" class="btn btn-apple">Masuk</button>
        </form>
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>