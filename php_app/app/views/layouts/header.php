<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caixa de Casal</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/budgets.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php if(isset($_SESSION['user_id'])) : ?>
    <nav class="navbar">
        <div class="container">
            <a href="<?php echo BASE_URL; ?>/dashboard" class="brand">Caixa de Casal</a>
            <ul class="nav-links">
                <li><a href="<?php echo BASE_URL; ?>/dashboard"><i class="fas fa-home"></i></a></li>
                <li><a href="<?php echo BASE_URL; ?>/transactions"><i class="fas fa-list"></i></a></li>
                <li><a href="<?php echo BASE_URL; ?>/budgets"><i class="fas fa-wallet"></i></a></li>
                <li><a href="<?php echo BASE_URL; ?>/reports"><i class="fas fa-chart-pie"></i></a></li>
                <li><a href="<?php echo BASE_URL; ?>/notifications"><i class="fas fa-bell"></i></a></li>
                <li><a href="<?php echo BASE_URL; ?>/users/logout"><i class="fas fa-sign-out-alt"></i></a></li>
            </ul>
        </div>
    </nav>
    <?php endif; ?>
    <div class="container main-content">
