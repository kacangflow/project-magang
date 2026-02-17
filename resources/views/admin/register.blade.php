<!DOCTYPE html>
<html>
<head>
    <title>Register Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            height:100vh;
            background: linear-gradient(135deg,#198754,#20c997);
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .card{
            width:420px;
            border-radius:20px;
        }
    </style>
</head>

<body>

<div class="card shadow p-4">

<h4 class="text-center mb-4 fw-bold">Register Admin</h4>

<form method="POST" action="{{ route('admin.register.store') }}">
@csrf

<input name="name" class="form-control mb-3" placeholder="Nama" required>
<input name="email" type="email" class="form-control mb-3" placeholder="Email" required>
<input name="password" type="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-success w-100">Register</button>

<div class="text-center mt-3">
<a href="{{ route('admin.login') }}">← Kembali Login</a>
</div>

</form>

</div>

</body>
</html>
