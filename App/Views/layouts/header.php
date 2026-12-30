<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentUser = $_SESSION['user'] ?? null;
?>

<?php if ($currentUser): ?>
<nav class="navbar navbar-light bg-white border-bottom px-3 mb-3">
    <span class="navbar-text">
        <?= htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8') ?>
        <span class="badge bg-secondary ms-1">
            <?= htmlspecialchars($currentUser['active_role'], ENT_QUOTES, 'UTF-8') ?>
        </span>
    </span>

    <?php if (count($currentUser['roles']) > 1): ?>
        <form method="POST" action="./index.php?route=switch-role" class="d-flex">
            <?php if ($currentUser['active_role'] === 'staff'): ?>
                <input type="hidden" name="role" value="member">
                <button type="submit" class="btn btn-outline-success btn-sm">Chuyển sang Member</button>
            <?php else: ?>
                <input type="hidden" name="role" value="staff">
                <button type="submit" class="btn btn-outline-primary btn-sm">Quay lại Staff</button>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</nav>
<?php endif; ?>