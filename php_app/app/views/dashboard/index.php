<?php require_once '../app/views/layouts/header.php'; ?>
<div class="dashboard-header">
    <h2>Visão Geral</h2>
    <?php if($data['partner_name']): ?>
        <p>Conectado com: <strong><?php echo $data['partner_name']; ?></strong></p>
    <?php else: ?>
        <a href="<?php echo BASE_URL; ?>/users/invite" class="btn btn-sm btn-outline">Convidar Parceiro(a)</a>
        <a href="<?php echo BASE_URL; ?>/users/link" class="btn btn-sm btn-outline">Vincular Código</a>
    <?php endif; ?>
</div>

<div class="stats-grid">
    <div class="card stat-card income">
        <h3>Entradas</h3>
        <p class="value">R$ <?php echo number_format($data['income'], 2, ',', '.'); ?></p>
    </div>
    <div class="card stat-card expense">
        <h3>Saídas</h3>
        <p class="value">R$ <?php echo number_format($data['expense'], 2, ',', '.'); ?></p>
    </div>
    <div class="card stat-card balance">
        <h3>Saldo</h3>
        <p class="value">R$ <?php echo number_format($data['balance'], 2, ',', '.'); ?></p>
    </div>
</div>

<div class="actions-bar">
    <a href="<?php echo BASE_URL; ?>/transactions/add?type=income" class="btn btn-success btn-lg flex-1"><i class="fas fa-plus"></i> Entrada</a>
    <a href="<?php echo BASE_URL; ?>/transactions/add?type=expense" class="btn btn-danger btn-lg flex-1"><i class="fas fa-minus"></i> Saída</a>
</div>

<div class="card recent-transactions">
    <h3>Últimos Lançamentos</h3>
    <?php if(empty($data['transactions'])): ?>
        <p>Nenhum lançamento recente.</p>
    <?php else: ?>
        <ul class="transaction-list">
            <?php foreach($data['transactions'] as $t): ?>
                <li class="transaction-item <?php echo $t->type; ?>">
                    <div class="info">
                        <span class="category"><?php echo $t->category_name; ?></span>
                        <span class="desc"><?php echo $t->description; ?></span>
                        <span class="user-badge"><?php echo substr($t->user_name, 0, 1); ?></span>
                    </div>
                    <div class="amount">
                        R$ <?php echo number_format($t->amount, 2, ',', '.'); ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <a href="<?php echo BASE_URL; ?>/transactions" class="btn btn-block btn-secondary">Ver Todos</a>
</div>
<?php require_once '../app/views/layouts/footer.php'; ?>
