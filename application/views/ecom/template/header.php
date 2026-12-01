<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title><?= isset($title) ? $title : 'Dashboard - Title' ?></title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" /> -->
    <link href="<?= base_url() ?>assets/css/styles.css" rel="stylesheet" />
    <script src="<?= base_url() ?>assets/plugins/fontawesome/js/all.js" crossorigin="anonymous"></script>
    <script src="<?= base_url() ?>assets/plugins/jquery/jquery-1.11.0.min.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/plugins/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/plugins/slick/slick-theme.css" />
</head>

<body class="sb-nav-fixed">

    <!-- Ikon SVG untuk alert (dipakai flashdata login/register) -->
    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <symbol id="check-circle-fill" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
        </symbol>
        <symbol id="exclamation-triangle-fill" viewBox="0 0 16 16">
            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
        </symbol>
    </svg>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-2" aria-label="Eighth navbar example">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">Title</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample07" aria-controls="navbarsExample07" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarsExample07">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?= base_url() ?>">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Kategori</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>
                </ul>
                <form role="search" class="me-3">
                    <input class="form-control" type="search" placeholder="Search" aria-label="Search">
                </form>

                <?php if ($this->session->has_userdata('pelanggan_login')) : ?>
                    <div class="text-end">
                        <a href="<?= base_url('profil') ?>" class="btn btn-outline-light me-2 ">Profil</a>
                        <a href="<?= base_url('keranjang') ?>" class="btn btn-outline-light me-2 ">Kerajang</a>
                        <a href="<?= base_url('logout') ?>" class="btn btn-danger">Logout</a>
                    </div>
                <?php else : ?>
                    <div class="text-end">
                        <a href="<?= base_url('login') ?>" class="btn btn-outline-light me-2 ">Login</a>
                        <a href="<?= base_url('register') ?>" class="btn btn-warning">Register</a>
                    </div>
                <?php endif ?>

            </div>
        </div>
    </nav>
