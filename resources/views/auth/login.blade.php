<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">


    <title>{{ config('app.name', 'Voice Member') }} - Login</title>

    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 14px;
            cursor: pointer;
            z-index: 10;
            color: #6c757d;
        }

        .form-floating .password-toggle {
            top: 17px;
            /* Adjusted for form-floating */
        }
    </style>
</head>

<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header bg-light text-center d-flex flex-column align-items-center justify-content-center" style="padding-top: 30px; padding-bottom: 30px;">
                                    <img src="{{ asset('assets/img/logo.png') }}" alt="Toyota Logo" class="img-fluid" style="max-height: 70px; margin-bottom: 5px;">
                                    <h3 class="text-primary font-weight-bold" style="font-family: 'Montserrat', sans-serif; margin-top: 0px;">Voice Member Login</h3>
                                </div>
                                <div class="card-body">
                                    @if(session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                    @endif

                                    @if(session('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                    @endif

                                    <form action="{{ route('login.process') }}" method="POST">
                                        @csrf
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="noreg" name="noreg" type="text" placeholder="Enter your registration number" required />
                                            <label for="noreg"><i class="fas fa-id-card me-1"></i>Registration Number</label>
                                        </div>

                                        <div class="form-floating mb-3 position-relative">
                                            <input class="form-control" id="password" name="password" type="password" placeholder="Password" required />
                                            <label for="password"><i class="fas fa-lock me-1"></i>Password</label>
                                            <span class="password-toggle" onclick="togglePassword('password', 'passwordIcon')">
                                                <i id="passwordIcon" class="fas fa-eye"></i>
                                            </span>
                                        </div>

                                        <div class="form-check mb-3">
                                            <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1" />
                                            <label class="form-check-label" for="remember">Remember me</label>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-center">
                                            <!-- <a class="small text-decoration-none" href="{{ route('settings') }}">Forgot Password?</a> -->
                                            <button type="submit" class="btn btn-success">Login</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center py-3">
                                    <div class="small">Toyota Voice Management System</div>
                                    <div class="small text-muted mt-2">© {{ date('Y') }} All Rights Reserved.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>

</html>
