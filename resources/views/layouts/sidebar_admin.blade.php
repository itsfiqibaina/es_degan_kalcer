<aside class="d-flex flex-column align-items-center position-fixed top-0 start-0 h-100 bg-white border-end shadow-sm" style="width: 82px; z-index: 100;">
    <div class="d-flex justify-content-center align-items-center bg-success bg-opacity-10 text-success rounded-4 shadow-sm mt-3 mb-4" style="width: 48px; height: 48px;">
        <i class="bi bi-cup-straw fs-4"></i>
    </div>

    <div class="d-flex flex-column align-items-center gap-2 w-100">
        <a href="{{ route('admin.dashboard') }}" class="position-relative d-flex justify-content-center align-items-center text-decoration-none rounded-4 {{ request()->routeIs('admin.dashboard') ? 'bg-success text-white shadow' : 'text-secondary' }}" style="width: 50px; height: 50px;" title="Dashboard">
            <i class="bi bi-cart3 fs-5"></i>
        </a>

        <a href="{{ route('admin.menu') }}" class="position-relative d-flex justify-content-center align-items-center text-decoration-none rounded-4 {{ request()->routeIs('admin.menu') ? 'bg-success text-white shadow' : 'text-secondary' }}" style="width: 50px; height: 50px;" title="Kelola Menu">
            <i class="bi bi-receipt fs-5"></i>
        </a>

        <a href="{{ route('admin.transaksi') }}" class="position-relative d-flex justify-content-center align-items-center text-decoration-none rounded-4 {{ request()->routeIs('admin.transaksi*') ? 'bg-success text-white shadow' : 'text-secondary' }}" style="width: 50px; height: 50px;" title="Kelola Transaksi">
            <i class="bi bi-clock-history fs-5"></i>
        </a>

        <a href="{{ route('admin.kelolaakun') }}" class="position-relative d-flex justify-content-center align-items-center text-decoration-none rounded-4 {{ request()->routeIs('admin.kelolaakun*') ? 'bg-success text-white shadow' : 'text-secondary' }}" style="width: 50px; height: 50px;" title="Kelola Akun Kasir">
            <i class="bi bi-person-lines-fill fs-5"></i>
        </a>
    </div>

    <div class="d-flex flex-column align-items-center gap-2 mt-auto mb-3">
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="d-flex justify-content-center align-items-center text-danger text-decoration-none rounded-4 border-0 bg-transparent p-0" style="width: 50px; height: 50px;" title="Logout">
                <i class="bi bi-box-arrow-right fs-5"></i>
            </button>
        </form>
    </div>
</aside>

<div id="sidebarToast" class="position-fixed top-0 end-0 m-4 bg-dark text-white px-3 py-2 rounded-3 shadow" style="display: none; z-index: 9999;">
</div>


<script>
function showToast(message) {

    const toast = document.getElementById('sidebarToast');

    toast.innerText = message;
    toast.style.display = 'block';

    clearTimeout(window.sidebarToastTimer);

    window.sidebarToastTimer = setTimeout(function () {

        toast.style.display = 'none';

    }, 2000);
}
</script>