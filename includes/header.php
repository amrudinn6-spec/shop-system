<?php
if (!isset($pageTitle)) {
    $pageTitle = "Home";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | OMEGA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }

        .nav-link {
            font-weight: 500;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #111827, #1f2937);
            color: white;
            border-radius: 24px;
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border-radius: 18px;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .rounded-4 {
            border-radius: 1.25rem !important;
        }

        .btn-dark, .btn-success, .btn-outline-dark {
            border-radius: 12px;
        }
/* =========================
   PREMIUM DARK MODE
========================= */

body.dark-mode {
    background: linear-gradient(to bottom, #0f172a, #111827);
    color: #f9fafb;
}

/* Navbar */
body.dark-mode .navbar {
    background-color: rgba(17, 24, 39, 0.95) !important;
    backdrop-filter: blur(8px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.35) !important;
}

body.dark-mode .nav-link,
body.dark-mode .navbar-brand {
    color: #f9fafb !important;
}

/* Hero Section */
body.dark-mode .hero-gradient {
    background: linear-gradient(135deg, #0f172a, #1e293b) !important;
    box-shadow: 0 20px 50px rgba(0,0,0,0.35);
}

/* Cards */
body.dark-mode .card,
body.dark-mode .list-group-item,
body.dark-mode .alert,
body.dark-mode .form-control,
body.dark-mode .form-select,
body.dark-mode footer {
    background-color: #1f2937 !important;
    color: #f9fafb !important;
    border: 1px solid #374151 !important;
}

/* Category / Product cards hover */
body.dark-mode .card-hover {
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

body.dark-mode .card-hover:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 35px rgba(0,0,0,0.4);
}

/* Text */
body.dark-mode .text-muted {
    color: #cbd5e1 !important;
}

body.dark-mode h1,
body.dark-mode h2,
body.dark-mode h3,
body.dark-mode h4,
body.dark-mode h5,
body.dark-mode h6,
body.dark-mode p,
body.dark-mode li,
body.dark-mode label,
body.dark-mode small,
body.dark-mode strong,
body.dark-mode .card-title {
    color: #f9fafb !important;
}

/* Inputs */
body.dark-mode .form-control,
body.dark-mode .form-select {
    box-shadow: none !important;
}

body.dark-mode .form-control::placeholder {
    color: #94a3b8 !important;
}

/* Buttons */
body.dark-mode .btn-dark {
    background-color: #f9fafb;
    color: #111827;
    border: none;
}

body.dark-mode .btn-dark:hover {
    background-color: #e5e7eb;
    color: #111827;
}

body.dark-mode .btn-outline-dark {
    border-color: #f9fafb;
    color: #f9fafb;
}

body.dark-mode .btn-outline-dark:hover {
    background-color: #f9fafb;
    color: #111827;
}

/* Telegram button glow */
body.dark-mode .btn-success {
    box-shadow: 0 0 20px rgba(34,197,94,0.25);
}

/* Footer */
body.dark-mode footer {
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.04);
}

/* Shop filter card */
body.dark-mode .shadow-sm,
body.dark-mode .shadow {
    box-shadow: 0 10px 25px rgba(0,0,0,0.3) !important;
}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/shop-system/">🛍️ OMEGA</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link" href="/shop-system/">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/shop-system/shop.php">Shop</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/shop-system/categories.php">Categories</a>
                </li>
                    <li class="nav-item">
    <a class="nav-link" href="/shop-system/contact.php">Contact</a>
</li>
                <li class="nav-item">
                    <button id="themeToggle" class="btn btn-outline-dark" type="button">
                        🌙
                    </button>
                </li>

                <li class="nav-item">
                    <a class="btn btn-success ms-lg-2" href="https://t.me/jaino821" target="_blank">
                        <i class="bi bi-telegram"></i> Order / Ask
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>