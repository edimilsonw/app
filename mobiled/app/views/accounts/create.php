<?php require_once '../app/views/layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3>Nova Conta</h3>
        <a href="<?= BASE_URL ?>/dashboard" class="btn-link"><i class="fas fa-times"></i></a>
    </div>

    <form action="<?= BASE_URL ?>/account/create" method="post">
        <div class="form-group">
            <label for="name">Nome da Conta</label>
            <input type="text" name="name" value="<?= $data['name'] ?>" placeholder="Ex: Carteira, Nubank..." required>
            <span class="expense"><?= $data['name_err'] ?></span>
        </div>

        <div class="form-group">
            <label for="initial_balance">Saldo Inicial</label>
            <input type="number" step="0.01" name="initial_balance" value="<?= $data['initial_balance'] ?>" placeholder="0,00">
        </div>

        <div class="form-group">
            <label for="type">Tipo de Conta</label>
            <select name="type">
                <option value="wallet" <?= $data['type'] == 'wallet' ? 'selected' : '' ?>>Carteira / Dinheiro</option>
                <option value="checking" <?= $data['type'] == 'checking' ? 'selected' : '' ?>>Conta Corrente</option>
                <option value="savings" <?= $data['type'] == 'savings' ? 'selected' : '' ?>>Poupança</option>
                <option value="investment" <?= $data['type'] == 'investment' ? 'selected' : '' ?>>Investimentos</option>
                <option value="other" <?= $data['type'] == 'other' ? 'selected' : '' ?>>Outro</option>
            </select>
        </div>

        <div class="form-group">
            <label for="color">Cor</label>
            <input type="color" name="color" value="<?= $data['color'] ?>" style="height: 40px; padding: 0;">
        </div>

        <button type="submit" class="btn btn-primary">Salvar Conta</button>
    </form>
</div>

<?php require_once '../app/views/layouts/bottom_nav.php'; ?>
