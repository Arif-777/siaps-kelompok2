<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - SIAPS IAPS 4.0</title>
    <link href="<?= base_url('vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="<?= base_url('css/sb-admin-2.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <div class="col-lg-6 d-none d-lg-flex bg-login-image align-items-center justify-content-center bg-light">
                            <div class="text-center p-4">
                                <i class="fas fa-graduation-cap fa-5x text-primary mb-3"></i>
                                <h4 class="text-gray-900 font-weight-bold">SIAPS IAPS 4.0</h4>
                                <p class="text-muted small mb-0">Sistem Informasi Akreditasi Program Studi<br>Kelompok 2</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4">Selamat Datang Kembali!</h1>
                                </div>

                                <?php if (session()->getFlashdata('success')) : ?>
                                    <div class="alert alert-success small"><?= esc(session()->getFlashdata('success')) ?></div>
                                <?php endif; ?>
                                <?php if (session()->getFlashdata('error')) : ?>
                                    <div class="alert alert-danger small"><?= esc(session()->getFlashdata('error')) ?></div>
                                <?php endif; ?>
                                <?php if ($errors = session()->getFlashdata('errors')) : ?>
                                    <div class="alert alert-danger small">
                                        <ul class="mb-0 pl-3">
                                            <?php foreach ($errors as $err) : ?>
                                                <li><?= esc($err) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <form class="user" action="<?= base_url('login') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <div class="form-group">
                                        <input type="email" name="email" class="form-control form-control-user"
                                               placeholder="Masukkan Alamat Email..." value="<?= old('email') ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="password" name="password" class="form-control form-control-user"
                                               placeholder="Password" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-user btn-block">
                                        Login
                                    </button>
                                </form>
                                <hr>
                                <div class="text-center">
                                    <a class="small" href="<?= base_url('register') ?>">Buat Akun Baru (Register)</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('js/sb-admin-2.min.js') ?>"></script>
</body>
</html>
