<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .site-header {
        width: 100%;
        background: #ffffff;
        border-bottom: 1px solid #e5e9e8;
        font-family: Arial, sans-serif;
    }

    .nav-wrap {
        max-width: 1150px;
        margin: auto;
        padding: 14px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Logo */

    .brand {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #172238;
    }

    .brand-mark {
        width: 32px;
        height: 32px;
        background: #128b8d;
        color: white;
        border-radius: 50% 50% 50% 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        transform: rotate(-45deg);
    }

    .brand-text {
        font-size: 21px;
        font-weight: bold;
    }

    .brand-text span {
        color: #128b8d;
    }

    .brand small {
        display: block;
        font-size: 9px;
        color: #7b8587;
        font-weight: normal;
        margin-top: 3px;
    }

    /* Navigation */

    nav {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    nav a {
        text-decoration: none;
        color: #263344;
        font-size: 14px;
        font-weight: 500;
        padding: 8px 0;
        transition: 0.3s;
    }

    nav a:hover {
        color: #128b8d;
    }

    /* Mobile Responsive */

    @media (max-width: 650px) {

        .nav-wrap {
            flex-direction: column;
            gap: 15px;
            padding: 15px;
        }

        nav {
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }

        nav a {
            font-size: 13px;
        }
    }

    @media (max-width: 360px) {
        nav {
            gap: 12px;
        }
    }
</style>

<header class="site-header">

    <div class="nav-wrap">

        <!-- Website Logo -->

        <a href="/laundry/index.php" class="brand">

            <div class="brand-mark">F</div>

            <div class="brand-text">
                Fresh<span>Fold</span>
                <small>Clean Clothes. Brighter Days.</small>
            </div>

        </a>

        <!-- Navigation Menu -->

        <nav>
            <a href="/laundry/index.php">Home</a>
            <a href="/laundry/pages/service.php">Services</a>
            <a href="/laundry/pages/about.php">About</a>
            <a href="/laundry/pages/contact.php">Contact</a>
        </nav>


        <nav class="navbar navbar-expand-lg navbar-dark ">
            <div class="container">


                <div class="ms-auto">

                    <?php if (isset($_SESSION['id'])): ?>

                        <span class="text-dark me-3">
                            Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </span>

                        <a href="/laundry/pages/logout.php" class="btn btn-danger">
                            Logout
                        </a>

                    <?php else: ?>

                        <button class="btn btn-outline-dark me-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                            Login
                        </button>

                        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#registerModal">
                            Register
                        </button>

                    <?php endif; ?>

                </div>

            </div>

        </nav>

    </div>


    <!-- REGISTER MODAL -->
    <div class="modal fade" id="registerModal" tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header bg-warning">

                    <h5 class="modal-title">Create Account</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <form action="pages/register.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>

                            <input type="text" name="user_name" class="form-control" placeholder="Enter your name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>

                            <input type="email" name="email" class="form-control" placeholder="Enter your email"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>

                            <input type="password" name="password" class="form-control" placeholder="Create password"
                                required>
                        </div>

                        <button type="submit" class="btn btn-warning w-100">
                            Register
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <!-- LOGIN MODAL -->
    <div class="modal fade" id="loginModal" tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header bg-dark text-white">

                    <h5 class="modal-title">User Login</h5>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <form action="pages/login.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label">Email</label>

                            <input type="email" name="email" class="form-control" placeholder="Enter your email"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>

                            <input type="password" name="password" class="form-control"
                                placeholder="Enter your password" required>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">
                            Login
                        </button>

                    </form>

                </div>

            </div>

        </div>

</header>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>