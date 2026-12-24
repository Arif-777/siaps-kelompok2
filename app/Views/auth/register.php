<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register - SIAPS IAPS 4.0</title>
    <link href="<?= base_url('vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="<?= base_url('css/sb-admin-2.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
<div class="container">
    <div class="card o-hidden border-0 shadow-lg my-5">
        <div class="card-body p-0">
            <div class="row">
                <div class="col-lg-5 d-none d-lg-flex bg-register-image align-items-center justify-content-center bg-light">
                    <div class="text-center p-4">
                        <i class="fas fa-user-plus fa-5x text-primary mb-3"></i>
                        <h4 class="text-gray-900 font-weight-bold">Registrasi Akun</h4>
                        <p class="text-muted small mb-0">Tim Akreditasi SIAPS IAPS 4.0</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Buat Akun Baru</h1>
                        </div>

                        <?php if ($errors = session()->getFlashdata('errors')) : ?>
                            <div class="alert alert-danger small">
                                <ul class="mb-0 pl-3">
                                    <?php foreach ($errors as $err) : ?>
                                        <li><?= esc($err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form class="user" action="<?= base_url('register') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <input type="text" name="full_name" class="form-control form-control-user"
                                       placeholder="Nama Lengkap" value="<?= old('full_name') ?>" required>
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" class="form-control form-control-user"
                                       placeholder="Alamat Email" value="<?= old('email') ?>" required>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <input type="password" name="password" class="form-control form-control-user"
                                           placeholder="Password (min. 6 karakter)" required>
                                </div>
                                <div class="col-sm-6">
                                    <input type="password" name="password_confirm" class="form-control form-control-user"
                                           placeholder="Ulangi Password" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-user btn-block">
                                Daftar Akun
                            </button>
                        </form>
                        <hr>
                        <div class="text-center">
                            <a class="small" href="<?= base_url('login') ?>">Sudah punya akun? Login di sini!</a>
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
