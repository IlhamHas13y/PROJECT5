<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Suendri">
    <title>Sistem Informasi Laundry - Tugas 2</title> <link href="<?php echo AST; ?>/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo AST; ?>/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo AST; ?>/css/style.css" rel="stylesheet">
</head>

<body>

    <div class="d-flex" id="wrapper">
        <div class="bg-primary border-right" id="sidebar-wrapper">
            <div class="sidebar-heading text-white fw-bold">LAUNDRY SYSTEM</div> <div class="list-group list-group-flush">
                <a href="<?php echo URL; ?>/dashboard" class="list-group-item list-group-item-action">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>

                <a href="<?php echo URL; ?>/pelanggan" class="list-group-item list-group-item-action">
                    <i class="bi bi-people me-2"></i> Data Pelanggan
                </a>

                <a href="<?php echo URL; ?>/layanan" class="list-group-item list-group-item-action">
                    <i class="bi bi-tags me-2"></i> Data Layanan
                </a>

                <a href="<?php echo URL; ?>/transaksi" class="list-group-item list-group-item-action">
                    <i class="bi bi-cart me-2"></i> Transaksi Laundry
                </a>

                <a href="<?php echo URL; ?>/users" class="list-group-item list-group-item-action">
                    <i class="bi bi-person-circle me-2"></i> Data Pengguna
                </a>
                
                <a href="<?php echo URL; ?>/index" class="list-group-item list-group-item-action text-danger">
                    <i class="bi bi-box-arrow-left me-2"></i> Logout
                </a>
            </div>
        </div>
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="menu-toggle">
                        <i class="bi bi-list"></i>
                    </button>
                    
                    <span class="navbar-text ms-auto fw-bold">
                        Halo, Administrator
                    </span>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <?php require_once ROOT . "app/views/" . $view . ".php"; ?>
            </div>
        </div>
    </div>

    <script src="<?php echo AST; ?>/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo AST; ?>/js/app.js"></script>

</body>

</html>