<!DOCTYPE html>
<html>

<head>
    <title>Login</title>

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

<div class="container">
    <div class="row vh-100 justify-content-center align-items-center">

        <div class="col-md-4 col-sm-10">

            <div class="card auth-card shadow-sm">

                <div class="card-body p-4">

                    <h4 class="text-center auth-title mb-4">Login</h4>

                    <form action="/login" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan email">
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password">
                        </div>

                        <button class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                    <div class="text-center mt-3">
                        <small>
                            Belum punya akun?
                            <a href="/register" class="text-primary text-decoration-none fw-semibold">
                                Register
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