<!DOCTYPE html>
<html>
<head>
    <title>Admin Login • Dokterappleid</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body{
            height:100vh;
            font-family:'Segoe UI',sans-serif;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;

            /* PREMIUM GRADIENT */
            background: linear-gradient(135deg,#4f46e5,#6610f2,#0d6efd);
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite;
        }

        /* ANIMASI BACKGROUND */
        @keyframes gradientMove{
            0%{background-position:0% 50%}
            50%{background-position:100% 50%}
            100%{background-position:0% 50%}
        }

        /* GLOW BACKGROUND EFFECT */
        body::before{
            content:"";
            position:absolute;
            width:700px;
            height:700px;
            background:#ffffff22;
            border-radius:50%;
            filter:blur(120px);
            top:-200px;
            right:-200px;
        }

        /* WRAPPER */
        .auth-wrapper{
            width:960px;
            border-radius:26px;
            overflow:hidden;
            background:white;
            box-shadow:0 40px 90px rgba(0,0,0,.35);
            animation:fadeIn .7s ease;
        }

        @keyframes fadeIn{
            from{opacity:0;transform:translateY(20px)}
            to{opacity:1;transform:translateY(0)}
        }

        /* LEFT SIDE */
        .left-side{
            background: linear-gradient(160deg,#0f172a,#1e293b);
            color:#fff;
            padding:70px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .glass-logo{
            width:70px;
            height:70px;
            background:rgba(255,255,255,.12);
            border-radius:18px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:26px;
            margin-bottom:25px;
        }

        .left-side h1{
            font-size:36px;
            font-weight:800;
        }

        .left-side p{
            opacity:.9;
            margin-top:12px;
        }

        .left-side ul{
            list-style:none;
            padding:0;
            margin-top:25px;
        }

        .left-side ul li{
            margin-bottom:12px;
            font-size:14px;
            display:flex;
            gap:8px;
        }

        /* RIGHT SIDE */
        .right-side{
            padding:65px;
        }

        /* INPUT */
        .input-group-text{
            border-radius:14px 0 0 14px;
            background:#f1f5f9;
            border:none;
        }

        .form-control{
            border-radius:0 14px 14px 0;
            border:none;
            background:#f8fafc;
            padding:12px;
        }

        .form-control:focus{
            box-shadow:0 0 0 3px #6366f122;
            background:white;
        }

        /* BUTTON PREMIUM */
        .btn-login{
            background:linear-gradient(135deg,#6366f1,#0d6efd);
            border:none;
            border-radius:14px;
            padding:12px;
            font-weight:600;
            transition:.25s;
        }

        .btn-login:hover{
            transform:translateY(-2px);
            box-shadow:0 8px 20px rgba(0,0,0,.15);
        }

        .small-link{
            font-size:14px;
        }

        @media(max-width:768px){
            .left-side{display:none;}
            .auth-wrapper{width:95%;}
        }
    </style>
</head>

<body>

<div class="auth-wrapper row g-0">

    {{-- LEFT --}}
    <div class="col-md-6 left-side">

        <div class="glass-logo">
            <i class="bi bi-tools"></i>
        </div>

        <h1>Admin System</h1>

        <p>
            Kelola layanan, galeri, booking, dan manajemen toko  
            Dokterappleid dengan cepat & profesional.
        </p>

        <ul>
            <li><i class="bi bi-check-circle-fill text-success"></i> Dashboard statistik</li>
            <li><i class="bi bi-check-circle-fill text-success"></i> Kelola layanan & harga</li>
            <li><i class="bi bi-check-circle-fill text-success"></i> Upload galeri</li>
            <li><i class="bi bi-check-circle-fill text-success"></i> Booking pelanggan</li>
        </ul>

    </div>


    {{-- RIGHT --}}
    <div class="col-md-6 right-side">

        <h4 class="fw-bold text-center mb-4">Login Admin</h4>

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            {{-- EMAIL --}}
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>

            {{-- PASSWORD --}}
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                <span class="input-group-text" onclick="togglePass()" style="cursor:pointer">
                    <i id="eye" class="bi bi-eye-slash"></i>
                </span>
            </div>

            <button class="btn btn-login w-100 text-white mb-3">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>

            <div class="text-center small-link">
                Belum punya akun?
                <a href="{{ route('admin.register') }}">Register</a>
            </div>

        </form>

    </div>

</div>

<script>
function togglePass(){
    const input = document.getElementById('password');
    const eye = document.getElementById('eye');

    if(input.type === 'password'){
        input.type = 'text';
        eye.classList.replace('bi-eye-slash','bi-eye');
    }else{
        input.type = 'password';
        eye.classList.replace('bi-eye','bi-eye-slash');
    }
}
</script>

</body>
</html>
