<?php require_once '../app/views/layouts/header.php'; ?>

<div class="card balance-card">
    <div class="card-header">
        <h3>Saldo Total</h3>
        <i class="fas fa-eye"></i>
    </div>
    <div class="balance-amount">R$ <?= number_format($data['total_balance'], 2, ',', '.') ?></div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Resumo do Mês</h3>
        <span class="text-muted"><?= date('F Y') ?></span>
    </div>
    <div style="display: flex; justify-content: space-between;">
        <div class="text-center">
            <div class="text-muted mb-1"><i class="fas fa-arrow-up income"></i> Receitas</div>
            <div class="income" style="font-weight: bold;">R$ <?= number_format($data['month_income'], 2, ',', '.') ?></div>
        </div>
        <div class="text-center">
            <div class="text-muted mb-1"><i class="fas fa-arrow-down expense"></i> Despesas</div>
            <div class="expense" style="font-weight: bold;">R$ <?= number_format($data['month_expense'], 2, ',', '.') ?></div>
        </div>
        <div class="text-center">
            <div class="text-muted mb-1"><i class="fas fa-coins text-primary"></i> Balanço</div>
            <div class="text-primary" style="font-weight: bold;">R$ <?= number_format($data['month_balance'], 2, ',', '.') ?></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Minhas Contas</h3>
        <i class="fas fa-chevron-right text-muted"></i>
    </div>
    <?php if (empty($data['accounts'])): ?>
        <p class="text-muted text-center">Nenhuma conta cadastrada.</p>
    <?php else: ?>
        <?php foreach($data['accounts'] as $account): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #eee;">
                <div style="display: flex; align-items: center;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background-color: <?= $account->color ?>; display: flex; align-items: center; justify-content: center; color: white; margin-right: 12px;">
                        <i class="fas fa-<?= $account->icon ?>"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600;"><?= $account->name ?></div>
                        <div class="text-muted" style="font-size: 0.8rem;"><?= ucfirst($account->type) ?></div>
                    </div>
                </div>
                <div style="font-weight: bold;">R$ <?= number_format($account->current_balance, 2, ',', '.') ?></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h3>Últimas Transações</h3>
        <i class="fas fa-list text-muted"></i>
    </div>
    <?php if (empty($data['recent_transactions'])): ?>
        <p class="text-muted text-center">Nenhuma transação recente.</p>
    <?php else: ?>
        <?php foreach($data['recent_transactions'] as $transaction): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <div style="display: flex; align-items: center;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background-color: <?= $transaction->category_color ?>; display: flex; align-items: center; justify-content: center; color: white; margin-right: 12px;">
                        <i class="fas fa-<?= $transaction->category_icon ?>"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600;"><?= $transaction->description ?></div>
                        <div class="text-muted" style="font-size: 0.8rem;"><?= $transaction->category_name ?> | <?= $transaction->account_name ?></div>
                    </div>
                </div>
                <div style="font-weight: bold;" class="<?= $transaction->type == 'expense' ? 'expense' : 'income' ?>">
                    <?= $transaction->type == 'expense' ? '-' : '+' ?> R$ <?= number_format($transaction->amount, 2, ',', '.') ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once '../app/views/layouts/bottom_nav.php'; ?>
