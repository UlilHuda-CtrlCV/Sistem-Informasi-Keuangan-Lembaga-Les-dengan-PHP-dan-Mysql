<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <button id="sidebarToggle" class="btn btn-outline-light me-2 d-lg-none">
            <i class="bi bi-list"></i>
        </button>
        <span class="navbar-brand"><?= ucfirst($_SESSION['role']) ?> - <?= htmlspecialchars($_SESSION['nama']) ?></span>
    </div>
</nav>