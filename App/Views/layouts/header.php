<?php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    error_reporting(E_ALL ^ E_DEPRECATED);

    require_once __DIR__ . '/../../../Config/database.php';

    $prd = 0;

    if (isset($_SESSION['cart'])) {
        $prd = count($_SESSION['cart']);
    }

    if (isset($_GET['ls'])) {
        echo "<script type=\"text/javascript\">alert(\"Bạn đã đăng nhập thành công!\");</script>";
    }

?>

<header>
    <!-- /header-top -->
    <!-- Menu ngang header -->
    <div class="container">
        <!-- Logo -->
        <div class="title">
            <a href="index.php" title="Library Management System"> </a>
        </div>
        <!-- /logo -->
        <div class="account">
            <!-- Logo and search -->
            <div class="logo">
                <!-- Logo -->
                <span><img src="" alt="Logo">Library Management System</span>
                
                <!-- search -->
                <span><input type="text" placeholder="Search..."></span>

                <!-- Login & logout -->
                <div class="row">
                    <?php if (isset($_SESSION['username'])): ?>

                        <!-- User information -->
                        <i class="fa fa-user fa-lg"></i>

                        <span>
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </span>

                        <!-- Logout button -->
                        <form method="POST" action="index.php?url=auth/logout" style="display: inline;">
                            <button type="submit" name="logout">
                                <i class="fa fa-sign-out"></i>
                                Đăng xuất
                            </button>
                        </form>

                        <?php else: ?>

                            <i class="fa fa-user fa-lg"></i>
                            <a href="../auth/login.php"> Đăng nhập </a>

                            &nbsp;

                            <i class="fa fa-users fa-lg"></i>
                            <a href="..auth/register.php"> Đăng ký </a>

                        <?php endif; ?>
                </div>

            </div>
        </div>
        <div class="clearfix"></div>

        <!-- Menu -->
        <nav class="navbar navbar-default" role="navigation">
            <div class="">
                
                <!-- nav -->
                    <div class="nav">
                    <p>Home</p>
                    <p>Books & Rosources</p>
                    <select name="" id="">
                        <option value="">All</option>
                        <option value="">Categories</option>
                        <option value="">Resources</option>
                    </select>
                    </div>

                

                            </div>
                        </div>
                    </form>
                </ul>
            </div>
                
        </nav>
    </div>
    <!-- /Menu ngang header -->
</header>
<!-- /header -->