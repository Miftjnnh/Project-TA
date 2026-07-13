<!DOCTYPE html>
<html>

<head>
    <title>Register</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .auth-card {
            border: none;
            border-radius: 16px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }

        .auth-title {
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6 col-sm-12">

            <div class="card auth-card shadow-sm">

                <div class="card-body p-4">

                    <h4 class="text-center auth-title mb-4">
                        Register
                    </h4>

                    <form action="/register" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Nama lengkap">
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Email">
                        </div>

                        <div class="mb-3">
                            <label>Nomor HP</label>
                            <input type="text" name="nomor_hp" class="form-control" placeholder="Nomor HP">
                        </div>

                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat"></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password">
                        </div>

                        <div class="mb-3">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password">
                        </div>

                        <button class="btn btn-primary w-100">
                            Register
                        </button>

                    </form>

                    <div class="text-center mt-3">
                        <small>
                            Sudah punya akun?
                            <a href="/login" class="text-primary text-decoration-none fw-semibold">
                                Login
                            </a>
                        </small>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>