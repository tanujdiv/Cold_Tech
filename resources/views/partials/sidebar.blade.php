<style>
    * {
        box-sizing: border-box;
    }

    .menu-toggle {
        display: none;
        position: fixed;
        top: 15px;
        left: 15px;
        z-index: 1100;
        border: none;
        background: #2563eb;
        color: white;
        width: 45px;
        height: 45px;
        border-radius: 10px;
        font-size: 22px;
        cursor: pointer;
    }

    .sidebar {
        width: 280px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        display: flex;
        flex-direction: column;
        background: linear-gradient(180deg, #0f172a, #1e293b);
        box-shadow: 6px 0 30px rgba(0, 0, 0, .18);
        z-index: 999;
        transition: .3s ease;
        overflow: hidden;
    }

    .sidebar-logo {
        padding: 24px 20px;
        text-align: center;
        color: white;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        flex-shrink: 0;
    }

    .sidebar-logo h3 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
    }

    .sidebar-logo small {
        opacity: .8;
    }

    .sidebar-menu {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 14px;
        min-height: 0;
    }

    .sidebar-menu::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-menu::-webkit-scrollbar-thumb {
        background: #475569;
        border-radius: 20px;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #cbd5e1;
        text-decoration: none;
        padding: 13px 16px;
        margin-bottom: 8px;
        border-radius: 14px;
        transition: .25s;
        font-weight: 500;
    }

    .sidebar a:hover {
        background: #2563eb;
        color: #fff;
    }

    /* ACTIVE LINK STYLE */
    .sidebar a.active {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        font-weight: 600;
        box-shadow: 0 8px 20px rgba(37, 99, 235, .25);
    }

    .logout-box {
        padding: 16px;
        border-top: 1px solid rgba(255, 255, 255, .08);
        background: #1e293b;
        flex-shrink: 0;
    }

    .logout-btn {
        width: 100%;
        border: none;
        padding: 14px;
        border-radius: 14px;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        font-weight: 600;
        cursor: pointer;
    }

    .overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .5);
        z-index: 998;
        display: none;
    }

    .overlay.show {
        display: block;
    }

    @media (max-width: 992px) {
        .sidebar {
            left: -280px;
        }

        .sidebar.show {
            left: 0;
        }

        .menu-toggle {
            display: block;
        }
    }
</style>

<button class="menu-toggle" onclick="toggleSidebar()">☰</button>

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <h3>Cold Tech</h3>
        <small>Admin Panel</small>
    </div>

    <div class="sidebar-menu">

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box"></i> Products
        </a>

        <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Categories
        </a>

        <a href="{{ route('taxes.index') }}" class="{{ request()->routeIs('taxes.*') ? 'active' : '' }}">
            <i class="bi bi-cash"></i> Charges
        </a>

        <a href="{{ route('orders.admin.index') }}" class="{{ request()->routeIs('orders.admin.*') ? 'active' : '' }}">
            <i class="bi bi-bag-check"></i> Orders
        </a>

        <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i> Reports
        </a>

        <a href="{{ route('admin.reviews.index') }}"
            class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
            <i class="bi bi-star-fill"></i> Reviews
        </a>

        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Users
        </a>

        <a href="{{ route('coupons.index') }}" class="{{ request()->routeIs('coupons.*') ? 'active' : '' }}">
            <i class="bi bi-ticket-perforated"></i> Coupons
        </a>

        <a href="{{ route('sliders.index') }}" class="{{ request()->routeIs('sliders.*') ? 'active' : '' }}">
            <i class="bi bi-image"></i> Banners
        </a>

        <a href="{{ route('settings.edit') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> Settings
        </a>

    </div>

    <div class="logout-box">
        <button class="logout-btn">Logout</button>
    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('overlay').classList.toggle('show');
    }
</script>
