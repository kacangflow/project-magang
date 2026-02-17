<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel • Dokterappleid</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        
        body{
            background:#f1f5f9;
            font-family:'Segoe UI',sans-serif;
            overflow-x:hidden;
        }
/* ===== PRINT STYLE ===== */
@media print {

    .sidebar,
    .topbar,
    .btn,
    select {
        display: none !important;
    }

    .content {
        margin-left: 0 !important;
        padding: 0 !important;
    }

    body {
        background: white;
    }

    .card {
        box-shadow: none !important;
        border: none !important;
    }

    .print-header {
        display: block !important;
        margin-bottom: 20px;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
    }

    @page {
        size: A4;
        margin: 20mm;
    }
}

/* default hidden */
.print-header {
    display: none;
}

/* ===== SIDEBAR MODERN ===== */
.sidebar{
    width:270px;
    height:100vh;
    position:fixed;
    background: linear-gradient(160deg,#0f172a,#1e293b,#0f172a);
    color:white;
    box-shadow:8px 0 30px rgba(0,0,0,.25);
    padding:18px 10px;

    /* penting */
    transition:all .3s ease;
    transform:translateX(0);
}

/* ================= SLIDE COLLAPSE ================= */

/* geser ke kiri */
.sidebar{
    width:270px;
    transition: transform .3s ease;
}

/* slide full */
.sidebar.collapsed{
    transform: translateX(-100%);
}

/* content animasi */
.content{
    margin-left:270px;
    transition: margin-left .3s ease;
}

/* saat collapse → konten full */
.sidebar.collapsed ~ .content{
    margin-left:0;
}



/* ===== BRAND ===== */
.sidebar .brand{
    font-weight:700;
    font-size:20px;
    padding:18px;
    border-radius:14px;
    background:rgba(255,255,255,.05);
    margin-bottom:20px;
    text-align:center;
    letter-spacing:.5px;
}


/* ===== GROUP TITLE ===== */
.sidebar .menu-title{
    font-size:11px;
    text-transform:uppercase;
    letter-spacing:1px;
    color:#94a3b8;
    padding:10px 16px 6px;
    margin-top:10px;
}


/* ===== LINK ===== */
.sidebar a{
    color:#cbd5e1;
    text-decoration:none;
    display:flex;
    align-items:center;
    gap:12px;
    padding:11px 14px;
    margin:4px 6px;
    border-radius:12px;
    transition:all .2s ease;
}


/* ===== ICON BOX ===== */
.sidebar a i{
    background:rgba(255,255,255,.08);
    width:34px;
    height:34px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:10px;
    font-size:15px;
}


/* ===== HOVER ===== */
.sidebar a:hover{
    background:#334155;
    transform:translateX(4px);
    color:#fff;
}


/* ===== ACTIVE ===== */
.sidebar a.active{
    background:#2563eb;
    color:white;
    box-shadow:0 6px 18px rgba(37,99,235,.35);
}

.sidebar a.active i{
    background:rgba(255,255,255,.2);
}


/* ===== TOPBAR ===== */
.topbar{
    background:white;
    padding:12px 20px;
    border-radius:14px;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
    margin-bottom:25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}


/* ===== CARD ===== */
.card{
    border:none;
    border-radius:16px;
    box-shadow:0 4px 14px rgba(0,0,0,.05);
}


/* ===== MOBILE ===== */
@media(max-width:768px){

    .sidebar{
        transform:translateX(-100%);
        position:absolute;
        z-index:1000;
    }

    .sidebar.show{
        transform:translateX(0);
    }

    .content{
        margin-left:0;
    }
}

    </style>
</head>

<body>

{{-- ===== SIDEBAR ===== --}}
<div class="sidebar" id="sidebar">

    <div class="brand">
        🛠 DokterAppleid Admin
    </div>


    {{-- ================= OPERASIONAL ================= --}}
    <div class="menu-title">Operasional</div>

    {{-- Dashboard (SEMUA ROLE) --}}
    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>


    {{-- ================= ADMIN ONLY ================= --}}
    @if(auth('admin')->user()->isAdmin())

        <a href="{{ route('admin.services') }}" class="{{ request()->routeIs('admin.services') ? 'active' : '' }}">
            <i class="bi bi-tools"></i>
            <span>Service</span>
        </a>

        <a href="{{ route('admin.invoices') }}" class="{{ request()->routeIs('admin.invoices') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span>Invoice</span>
        </a>

        <a href="{{ route('admin.customers') }}" class="{{ request()->routeIs('admin.customers') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i>
            <span>Customer</span>
        </a>

        <a href="{{ route('admin.technicians') }}" class="{{ request()->routeIs('admin.technicians') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Teknisi</span>
        </a>

        <a href="{{ route('admin.spareparts') }}" class="{{ request()->routeIs('admin.spareparts') ? 'active' : '' }}">
            <i class="bi bi-cpu"></i>
            <span>Sparepart</span>
        </a>

    @endif



    {{-- ================= KASIR ONLY ================= --}}
    @if(auth('admin')->user()->isKasir())

        <a href="{{ route('kasir.dashboard') }}"
           class="{{ request()->routeIs('kasir.*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i>
            <span>Kasir</span>
        </a>

    @endif



    {{-- ================= KEUANGAN (ADMIN ONLY) ================= --}}
    @if(auth('admin')->user()->isAdmin())

        <div class="menu-title">Keuangan</div>

        <a href="{{ route('admin.finance') }}" class="{{ request()->routeIs('admin.finance') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i>
            <span>Keuangan</span>
        </a>

        <a href="{{ route('admin.debts') }}" class="{{ request()->routeIs('admin.debts') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i>
            <span>Tagihan</span>
        </a>

        <a href="{{ route('admin.commissions') }}" class="{{ request()->routeIs('admin.commissions') ? 'active' : '' }}">
            <i class="bi bi-percent"></i>
            <span>Komisi</span>
        </a>

        <a href="{{ route('admin.incidents') }}" class="{{ request()->routeIs('admin.incidents') ? 'active' : '' }}">
            <i class="bi bi-exclamation-triangle"></i>
            <span>Insiden</span>
        </a>

    @endif



    {{-- ================= SISTEM (ADMIN ONLY) ================= --}}
    @if(auth('admin')->user()->isAdmin())

        <div class="menu-title">Sistem</div>

        <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i>
            <span>Laporan</span>
        </a>

        <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>Pengaturan</span>
        </a>

    @endif



    {{-- LOGOUT (SEMUA ROLE) --}}
    <form method="POST" action="{{ route('admin.logout') }}" class="mt-4 px-3">
        @csrf
        <button class="btn btn-danger w-100 rounded-3">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </button>
    </form>

</div>





{{-- ===== CONTENT ===== --}}
<div class="content">

    {{-- TOPBAR --}}
    <div class="topbar">

        <button class="btn btn-light d-md-none" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>

        <div class="d-flex align-items-center gap-2">
    <button class="btn btn-light btn-sm" onclick="toggleCollapse()">
        <i class="bi bi-layout-sidebar"></i>
    </button>

    <div class="fw-semibold">
        Admin Dashboard
    </div>
</div>


        <div>
            👋 {{ auth('admin')->user()->name ?? 'Admin' }}
        </div>

    </div>


    {{-- PAGE CONTENT --}}
    @yield('content')

</div>



<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('show');
}
</script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Bootstrap JS (WAJIB untuk modal, dropdown, dll) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script halaman -->
@stack('scripts')

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('show');
}

const sidebar = document.getElementById('sidebar');

function toggleCollapse(){
    sidebar.classList.toggle('collapsed');

    localStorage.setItem(
        'sidebar-collapsed',
        sidebar.classList.contains('collapsed')
    );
}

if(localStorage.getItem('sidebar-collapsed') === 'true'){
    sidebar.classList.add('collapsed');
}
</script>

</body>
</html>

