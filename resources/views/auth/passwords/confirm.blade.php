<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Password | Aplikasi Sewa Laptop</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #000 url("../assets/images/authentication/img-auth-bg-3.jpg") no-repeat right center;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            border: none;
            border-radius: 20px;
            backdrop-filter: blur(12px);
            background: rgba(15, 25, 40, 0.85); /* translucent dark blue */
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
            color: #e8f0ff;
            text-align: center;
            padding: 2rem;
        }

        .card-header {
            background: linear-gradient(90deg, #004aad, #0073e6);
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            color: #fff;
            font-weight: 600;
            font-size: 1.3rem;
            padding: 1rem;
        }

        .form-label {
            color: #cfd8e3;
            font-weight: 500;
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff;
            border-radius: 8px;
        }

        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.25);
            border-color: #3390ff;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
            color: #fff;
        }

        .btn-primary {
            background: linear-gradient(90deg, #0059d6, #007bff);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            color: #fff;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #0066e0, #3390ff);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 102, 255, 0.3);
        }

        .text-link {
            color: #4d90fe;
            text-decoration: none;
            font-weight: 500;
        }

        .text-link:hover {
            text-decoration: underline;
            color: #6aa8ff;
        }

        .logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="card shadow">
                    <div class="card-header">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
                        <div>Konfirmasi Password</div>
                    </div>

                    <div class="card-body">
                        <p class="text-light mb-4">
                            Silakan masukkan password Anda untuk melanjutkan.
                        </p>

                        <form method="POST" action="{{ route('password.confirm') }}">
                            @csrf

                            <div class="mb-3 text-start">
                                <label for="password" class="form-label">Password</label>
                                <input id="password" 
                                       type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary">
                                    Konfirmasi Password
                                </button>
                            </div>
                        </form>

                        <div class="mt-4">
                            <a href="{{ route('home') }}" class="text-link">Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
