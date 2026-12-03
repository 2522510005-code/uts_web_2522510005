<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? html_escape($title) : 'Rental' ?> | INDRA IRIANSA - 2522510005</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background:#f4f6f9; font-size:14px; }
        .sidebar { min-height:100vh; background:#343a40; }
        .sidebar .brand { color:#fff; font-weight:600; padding:16px; border-bottom:1px solid #4b545c; }
        .sidebar .nav-link { color:#c2c7d0; padding:10px 16px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background:#007bff; color:#fff; }
        .sidebar .menu-head { color:#8a939c; font-size:11px; text-transform:uppercase; padding:12px 16px 4px; }
        .content-header h4 { font-weight:400; color:#555; }
        .table thead th { font-size:12px; vertical-align:middle; }
        .table td { font-size:12px; vertical-align:middle; }
        .thumb { width:38px; height:28px; object-fit:cover; border:1px solid #ddd; }
        label { font-weight:600; font-size:12px; }
    </style>
</head>
<body>
<div class="container-fluid">
<div class="row">
    <!-- ======= MENU (sidebar) ======= -->
    <nav class="col-md-2 p-0 sidebar">
        <div class="brand"><i class="fas fa-car"></i> Rental Mobil</div>
        <div class="menu-head">Menu Utama</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="<?= site_url('Dashboard') ?>" class="nav-link <?= in_array($this->uri->segment(1), array('', 'Dashboard')) ? 'active' : '' ?>"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard</a>
            </li>
        </ul>
        <div class="menu-head">Master Data</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'Penyewa_C005' ? 'active' : '' ?>"
                   href="<?= site_url('Penyewa_C005') ?>"><i class="fas fa-users mr-2"></i>Penyewa</a>
            </li>
        </ul>
    </nav>

    <!-- ======= KONTEN ======= -->
    <main class="col-md-10 p-4">
