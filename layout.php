<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once('db_connect.php');
$user_name = $_SESSION['user_name'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaptopStore | Smart Tech for You</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* ===== Navbar Style ===== */
        nav {
            background-color: #0d1b2a;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand {
            font-weight: bold;
            color: #00b4d8 !important;
            font-size: 1.7rem;
            letter-spacing: 1px;
        }

        .nav-link {
            color: #f1f1f1 !important;
            font-weight: 500;
            font-size: 1.1rem;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #00b4d8 !important;
        }

        /* ===== Search Bar ===== */
        .search-bar input {
            border-radius: 25px;
            padding: 6px 15px;
            border: 1px solid #00b4d8;
            background: #1b263b;
            color: #fff;
        }

        .search-bar input::placeholder {
            color: #adb5bd;
        }

        .search-bar button {
            border-radius: 25px;
            background-color: #00b4d8;
            color: white;
            border: none;
            padding: 6px 15px;
        }

        .search-bar button:hover {
            background-color: #0096c7;
        }

        /* ===== Buttons ===== */
        .btn-login,
        .btn-register,
        .btn-logout {
            border-radius: 25px;
            font-weight: 500;
            border: none;
            padding: 6px 15px;
        }

        .btn-login,
        .btn-register {
            background-color: #00b4d8;
            color: white;
        }

        .btn-login:hover,
        .btn-register:hover {
            background-color: #0096c7;
        }

        .btn-logout {
            background-color: #ef233c;
            color: white;
        }

        .btn-logout:hover {
            background-color: #d90429;
        }

        /* Username dropdown items */
        .dropdown-menu a:hover {
            background-color: #e7f5ff;
            color: #0077b6 !important;
        }
    </style>
</head>

<body class="<?php echo isset($body_class) ? $body_class : 'd-flex flex-column min-vh-100'; ?>">

    <!-- ===== Navbar ===== -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-laptop"></i> LaptopStore</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">

                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="shop.php">Products</a></li>
                    <!--<li class="nav-item"><a class="nav-link" href="offers.php">Offers</a></li> -->

                    <!-- ===== Search Bar ===== -->
                    <li class="nav-item mx-2 search-bar d-flex">
                        <form class="d-flex" action="shop.php" method="get">
                            <input type="text" name="search" placeholder="Search..." class="form-control me-2">
                            <button type="submit"><i class="bi bi-search"></i></button>
                        </form>
                    </li>

                    
                    <!-- ===== User Dropdown ===== -->
                    <?php if ($user_name): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-info" href="#" id="userDropdown"
                                role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> Hello, <?= htmlspecialchars($user_name) ?>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                                <li><a class="dropdown-item" href="profile.php">👤 My Profile</a></li>
                                <li><a class="dropdown-item" href="my_orders.php">📦 My Orders</a></li>
                                <li><a class="dropdown-item" href="cart.php">🛒 My Cart</a></li>
                                <li><a class="dropdown-item" href="wishlist.php">❤️ My Wishlist</a></li>

                                <li><hr class="dropdown-divider"></li>

                                <li><a class="dropdown-item text-danger" href="logout.php">🚪 Logout</a></li>
                            </ul>
                        </li>

                    <?php else: ?>

                        <li class="nav-item ms-2"><a href="login.php" class="btn btn-login me-2">Login</a></li>
                        <li class="nav-item"><a href="register.php" class="btn btn-register">Register</a></li>

                    <?php endif; ?>

                </ul>
            </div>

        </div>
    </nav>

    <!-- Page Content Below -->
    <div class="flex-fill">
