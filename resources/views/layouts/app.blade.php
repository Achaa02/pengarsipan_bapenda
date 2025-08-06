<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Kumdag')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --accent: #4cc9f0;
            --sidebar-bg: #1d3557;
            --sidebar-header-bg: #14213d;
            --sidebar-link-color: #f1faee;
            --sidebar-link-hover-bg: #457b9d;
            --text-color: #2b2d42;
            --light-bg: #f8f9fa;
            --success: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --card-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light-bg);
            color: var(--text-color);
            min-height: 10vh;
            font-size: 0.95rem;
            overflow-x: hidden;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* --- Sidebar --- */
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            background: var(--sidebar-bg);
            color: var(--sidebar-link-color);
            transition: var(--transition);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            height: 100vh;
            overflow-y: auto;
        }
        
        #sidebar.active {
            margin-left: -250px;
        }

        .sidebar-header {
            padding: 20px 15px;
            background: var(--sidebar-header-bg);
            text-align: center;
            font-weight: 700;
            font-size: 1.3rem;
            position: relative;
            overflow: hidden;
            border-bottom: 3px solid var(--accent);
        }

        #sidebar ul.components {
            padding: 20px 0;
        }

        #sidebar ul li a {
            padding: 14px 20px;
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--sidebar-link-color);
            display: flex;
            align-items: center;
            transition: var(--transition);
            position: relative;
            margin: 0 10px;
            border-radius: 6px;
            text-decoration: none;
        }

        #sidebar ul li a::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            height: 80%;
            width: 4px;
            background: var(--accent);
            transform: translateY(-50%) translateX(-12px);
            opacity: 0;
            border-radius: 0 4px 4px 0;
            transition: transform 0.4s ease, opacity 0.4s ease;
        }

        #sidebar ul li a:hover {
            background: var(--sidebar-link-hover-bg);
            color: white;
            transform: translateX(4px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        #sidebar ul li a.active {
            background: var(--sidebar-link-hover-bg);
            color: white;
            transform: translateX(0);
        }

        #sidebar ul li a.active::before {
            transform: translateY(-50%) translateX(0);
            opacity: 1;
        }

        #sidebar ul li a i {
            margin-right: 12px;
            font-size: 1.2rem;
            width: 22px;
            text-align: center;
        }
        
        #sidebar ul li a:hover i,
        #sidebar ul li a.active i {
            color: var(--accent);
            transition: color 0.3s ease;
        }


        /* --- Main Content --- */
        #content {
            flex-grow: 1;
            padding: 20px 25px;
            transition: var(--transition);
            width: 100%;
            margin-left: 250px;
        }
        
        #content.active {
            margin-left: 0;
        }

        /* --- Navbar --- */
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.04);
            border-radius: 10px;
            padding: 10px 20px;
            margin-bottom: 25px;
            backdrop-filter: blur(4px);
        }

        .navbar-brand-desktop {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
        }

        .navbar-brand-mobile {
            display: none;
        }

        .navbar-toggler {
            border: none;
            padding: .3rem .7rem;
            transition: var(--transition);
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            padding: 8px 0;
        }

        .dropdown-item {
            padding: 0.7rem 1.2rem;
            transition: var(--transition);
            font-weight: 500;
            display: flex;
            align-items: center;
            color: var(--text-color);
        }

        .dropdown-item:hover {
            background: rgba(67, 97, 238, 0.08);
            color: var(--primary);
        }

        .dropdown-item i {
            margin-right: 8px;
        }

        /* --- Main Header & Alerts --- */
        .main-header h2 {
            font-weight: 700;
            color: var(--primary);
            margin: 0;
            padding-bottom: 8px;
            font-size: 1.7rem;
            border-bottom: 2px solid var(--primary);
            display: inline-block;
        }

        .alert-success {
            background: var(--success);
            color: white;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
        }

        /* --- Footer --- */
        .app-footer {
            text-align: center;
            padding: 15px;
            color: #6c757d;
            font-size: 0.85rem;
            margin-top: auto;
        }

        /* --- Media Queries --- */
        @media (max-width: 992px) {
            #sidebar {
                margin-left: -250px;
                position: fixed;
                box-shadow: 5px 0 25px rgba(0, 0, 0, 0.15);
            }
            
            #sidebar.active {
                margin-left: 0;
            }
            
            #content {
                width: 100%;
                margin-left: 0;
            }

            .navbar-brand-desktop {
                display: none;
            }

            .navbar-brand-mobile {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <div class="wrapper d-flex">
        <nav id="sidebar">
            <div class="sidebar-header">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="bi bi-building-gear me-2" style="font-size: 1.6rem;"></i>
                    <span>Bapenda</span>
                </div>
            </div>
            <ul class="list-unstyled components">
                <li>
                    <a href="{{ route('kumdag.index') }}">
                        <i class="bi bi-shop"></i> Kumdag
                    </a>
                </li>
                <li>
                    <a href="{{ route('sekretariat.index') }}">
                        <i class="bi bi-person-workspace"></i> Sekretariat
                    </a>
                </li>
                <li>
                    <a href="{{ route('alamanda.index') }}">
                        <i class="bi bi-building"></i> Hotel Alamanda
                    </a>
                </li> 
                <li>
                    <a href="{{ route('nusantara.index') }}">
                        <i class="bi bi-building"></i> Hotel Nusantara
                    </a>
                </li>   
                <li>
                    <a href="{{ route('pertanian.index') }}">
                        <i class="bi bi-building"></i> Pertanian
                    </a>
                </li> 
                <li>
                    <a href="{{ route('victory.index') }}">
                        <i class="bi bi-building"></i> Hotel Victori Tentena
                    </a>
                </li>  
                <li>
                    <a href="{{ route('pandawa.index') }}">
                        <i class="bi bi-building"></i> Hotel Pandawa
                    </a>
                </li>     
                <li>
                    <a href="{{ route('nasional.index') }}">
                        <i class="bi bi-building"></i> Hotel Nasional Lore(Napu)
                    </a>
                </li>                                                                                              
            </ul>
        </nav>

        <div id="content" class="d-flex flex-column">
            <nav class="navbar navbar-expand-lg navbar-light rounded">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-primary d-inline-block d-lg-none me-auto">
                        <i class="bi bi-list"></i>
                    </button>
                    <div class="ms-auto d-flex align-items-center">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="avatar me-2">
                                    <div style="width: 32px; height: 32px; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.9rem;">A</div>
                                </div>
                                <span class="d-none d-md-inline">Admin</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">                        
                                <li>
                                    <form action="#" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="filter: invert(1);"></button>
                </div>
            @endif

            <div class="content-container flex-grow-1">
                @yield('content')
            </div>
            
            <div class="app-footer">
                <div class="text-muted">© 2025 Bapenda - Hak Cipta Dilindungi</div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            const toggleBtn = document.getElementById('sidebarCollapse');
            
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    sidebar.classList.toggle('active');
                    content.classList.toggle('active');
                });
            }

            // Set active class on sidebar links based on current URL
            const sidebarLinks = document.querySelectorAll('#sidebar ul li a');
            const pathCheck = window.location.pathname.replace(/\/$/, '');

            sidebarLinks.forEach(link => {
                const linkUrl = new URL(link.href);
                const linkPath = linkUrl.pathname.replace(/\/$/, '');
                link.classList.remove('active');

                if (pathCheck === linkPath) {
                    link.classList.add('active');
                }
            });

            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>