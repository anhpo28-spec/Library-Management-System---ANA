<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    error_reporting(E_ALL ^ E_DEPRECATED);

    require_once __DIR__ . '/../../../Config/database.php';

    $prd = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

    if (isset($_GET['ls'])) {
        echo '<script type="text/javascript">alert("Bạn đã đăng nhập thành công!");</script>';
    }

    $currentUser = $_SESSION['user'] ?? null;
?>

<header>
    <div class="container">
        <!-- Logo -->
        <div class="title">
            <a href="index.php" title="Library Management System"></a>
        </div>

        <div class="account">
            <div class="logo">
                <!-- Logo -->
                <span><img src="" alt="Logo"> Library Management System</span>
                
                <!-- Search -->
                <span><input type="text" placeholder="Search..."></span>

                <!-- Login, Role Switch & Logout -->
                <div class="row">
                    <?php if ($currentUser): ?>
                        <i class="fa fa-user fa-lg"></i>
                        <span>
                            <?= htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8') ?>
                            <span class="badge bg-secondary ms-1">
                                <?= htmlspecialchars($currentUser['active_role'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </span>

                        <!-- Nút chuyển vai trò (Staff / Member) -->
                        <?php if (!empty($currentUser['roles']) && count($currentUser['roles']) > 1): ?>
                            <form method="POST" action="./index.php?route=switch-role" style="display: inline;">
                                <?php if ($currentUser['active_role'] === 'staff'): ?>
                                    <input type="hidden" name="role" value="member">
                                    <button type="submit" class="btn btn-outline-success btn-sm">Chuyển sang Member</button>
                                <?php else: ?>
                                    <input type="hidden" name="role" value="staff">
                                    <button type="submit" class="btn btn-outline-primary btn-sm">Quay lại Staff</button>
                                <?php endif; ?>
                            </form>
                        <?php endif; ?>

                        <!-- Nút đăng xuất -->
                        <form method="POST" action="./index.php?route=logout" style="display: inline;">
                            <button type="submit" name="logout" class="btn btn-link btn-sm">
                                <i class="fa fa-sign-out"></i> Đăng xuất
                            </button>
                        </form>
                    <?php else: ?>
                        <i class="fa fa-user fa-lg"></i>
                        <a href="./index.php?route=login">Đăng nhập</a>
                        &nbsp;
                        <i class="fa fa-users fa-lg"></i>
                        <a href="./index.php?route=register">Đăng ký</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>

        <!-- Menu điều hướng -->
        <nav class="navbar navbar-default" role="navigation">
            <div class="nav">
                <a href="index.php">Home</a>
                <a href="./index.php?route=books">Books &amp; Resources</a>
                <select name="category" id="category-select">
                    <option value="">All</option>
                    <option value="categories">Categories</option>
                    <option value="resources">Resources</option>
                </select>
            </div>
        </nav>
    </div>
</header>
