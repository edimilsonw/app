<?php require_once '../app/views/layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3>Transações</h3>
        <a href="<?= BASE_URL ?>/transactions/add" class="btn-link"><i class="fas fa-plus"></i></a>
    </div>

    <?php if (empty($data['transactions'])): ?>
        <p class="text-muted text-center">Nenhuma transação encontrada.</p>
    <?php else: ?>
        <?php foreach($data['transactions'] as $transaction): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #eee;">
                <div style="display: flex; align-items: center;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background-color: <?= $transaction->category_color ?>; display: flex; align-items: center; justify-content: center; color: white; margin-right: 12px;">
                        <i class="fas fa-<?= $transaction->category_icon ?>"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600;"><?= $transaction->description ?></div>
                        <div class="text-muted" style="font-size: 0.8rem;">
                            <?= date('d/m/Y', strtotime($transaction->date)) ?> | <?= $transaction->category_name ?>
                        </div>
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
