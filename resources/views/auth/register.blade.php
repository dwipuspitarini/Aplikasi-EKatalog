<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 mx-auto">
        <div class="card shadow">
            <div class="card-body">
                <h4 class="text-center mb-3">SIGN IN</h4>

                {{-- 🔴 ERROR VALIDASI --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.process') }}">
                    @csrf

                    <input type="text" name="username" class="form-control mb-3"
                           placeholder="Username" required>

                    <input type="password" name="password" class="form-control mb-3"
                           placeholder="Password" required>

                    <input type="password" name="password_confirmation" class="form-control mb-3"
                           placeholder="Ulangi Password" required>

                    <button type="submit" class="btn btn-success w-100">Daftar</button>

                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}">Sudah punya akun?</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>
