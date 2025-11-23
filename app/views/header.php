<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?? 'Sistema de Inventario' ?></title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="fas fa-user"></i> <?= $_SESSION['username'] ?? 'Usuario' ?>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">
            <?= $_SESSION['username'] ?? 'Usuario' ?>
            <br><small class="text-muted">
              <span class="badge <?= ($_SESSION['role'] ?? '') === 'admin' ? 'badge-danger' : 'badge-success' ?>">
                <?= ucfirst($_SESSION['role'] ?? 'employee') ?>
              </span>
            </small>
          </span>
          <div class="dropdown-divider"></div>
          <a href="?url=Auth/changePassword" class="dropdown-item">
            <i class="fas fa-key mr-2"></i> Cambiar Contraseña
          </a>
          <div class="dropdown-divider"></div>
          <a href="?url=Auth/logout" class="dropdown-item">
            <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
          </a>
        </div>
      </li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="?url=Dashboard/index" class="brand-link">
      <span class="brand-text font-weight-light">📦 InventarioPro</span>
    </a>

    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item">
            <a href="?url=Dashboard/index" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="?url=Product/index" class="nav-link">
              <i class="nav-icon fas fa-boxes"></i>
              <p>Productos</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="?url=Sale/index" class="nav-link">
              <i class="nav-icon fas fa-cash-register"></i>
              <p>Ventas</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="?url=Barcode/search" class="nav-link">
              <i class="nav-icon fas fa-barcode"></i>
              <p>Códigos de Barras</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="?url=Report/index" class="nav-link">
              <i class="nav-icon fas fa-chart-bar"></i>
              <p>Reportes</p>
              <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <i class="fas fa-angle-left right"></i>
              <?php endif; ?>
            </a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="?url=Report/custom" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Reportes Personalizados</p>
                </a>
              </li>
            </ul>
            <?php endif; ?>
          </li>
          <li class="nav-item">
            <a href="?url=Export/index" class="nav-link">
              <i class="nav-icon fas fa-download"></i>
              <p>Exportar Datos</p>
            </a>
          </li>
          <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <li class="nav-item">
            <a href="?url=User/index" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>Usuarios</p>
            </a>
          </li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><?= $pageTitle ?? 'Dashboard' ?></h1>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">