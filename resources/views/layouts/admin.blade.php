<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cold Tech Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6f9;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, #0f172a, #1e293b);
            z-index: 1000;
            transition: .3s;
        }

        /* CONTENT */
        .content-wrapper {
            margin-left: 280px;
            min-height: 100vh;
            transition: .3s;
        }

        .content {
            padding: 20px;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 14px 24px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .06);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            position: sticky;
            top: 0;
            z-index: 500;
        }

        .admin-heading {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: white;
            padding: 10px 22px;
            border-radius: 30px;
            font-size: 20px;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(37, 99, 235, .25);
            margin: 0;
        }

        /* MENU BUTTON */
        .menu-toggle {
            display: none;
            font-size: 24px;
            border: none;
            background: #2563eb;
            color: white;
            width: 46px;
            height: 46px;
            border-radius: 12px;
        }

        .sidebar-overlay {
            display: none;
        }

        /* TABLET */
        @media (max-width: 992px) {
            .sidebar {
                width: 240px;
            }

            .content-wrapper {
                margin-left: 240px;
            }

            .admin-heading {
                font-size: 18px;
                padding: 9px 18px;
            }
        }

        /* MOBILE */
        @media (max-width: 768px) {
            .sidebar {
                left: -280px;
                width: 280px;
            }

            .sidebar.show {
                left: 0;
            }

            .content-wrapper {
                margin-left: 0;
            }

            .content {
                padding: 14px;
            }

            .menu-toggle {
                display: block;
            }

            .topbar {
                justify-content: space-between;
                padding: 12px 14px;
            }

            .admin-heading {
                font-size: 16px;
                padding: 8px 14px;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .5);
                z-index: 999;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        /* SMALL MOBILE */
        @media (max-width: 480px) {
            .admin-heading {
                font-size: 14px;
                padding: 8px 12px;
            }

            .menu-toggle {
                width: 42px;
                height: 42px;
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

    @include('partials.sidebar')

    <div class="sidebar-overlay" id="overlay"></div>

    <div class="content-wrapper">

        <div class="topbar">
            <button class="menu-toggle" id="menuBtn">
                <i class="bi bi-list"></i>
            </button>

            <h5 class="admin-heading mb-0">
                <i class="bi bi-shield-lock me-2"></i> Admin Panel
            </h5>
        </div>

        <div class="content">
            @yield('content')
        </div>
    </div>

    <script>
        const menuBtn = document.getElementById('menuBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        if (menuBtn) {
            menuBtn.addEventListener('click', function() {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        }
    </script>

</body>

</html>
