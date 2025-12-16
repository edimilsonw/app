<?php require_once '../app/views/layouts/header.php'; ?>

<style>
    .type-selector {
        display: flex;
        background-color: #eee;
        border-radius: 25px;
        margin-bottom: 20px;
        padding: 4px;
    }
    .type-option {
        flex: 1;
        text-align: center;
        padding: 8px;
        border-radius: 20px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }
    .type-option.active.expense {
        background-color: var(--danger-color);
        color: white;
    }
    .type-option.active.income {
        background-color: var(--success-color);
        color: white;
    }
</style>

<div class="card">
    <div class="card-header">
        <h3>Nova Transação</h3>
        <a href="<?= BASE_URL ?>/dashboard" class="btn-link"><i class="fas fa-times"></i></a>
    </div>

    <form action="<?= BASE_URL ?>/transactions/add" method="post" id="transactionForm">
        <div class="type-selector">
            <div class="type-option active expense" id="btn-expense" onclick="setType('expense')">Despesa</div>
            <div class="type-option" id="btn-income" onclick="setType('income')">Receita</div>
        </div>
        <input type="hidden" name="type" id="type" value="expense">

        <div class="form-group">
            <label for="amount">Valor</label>
            <input type="number" step="0.01" name="amount" value="<?= $data['amount'] ?>" placeholder="0,00" required style="font-size: 2rem; text-align: center; color: var(--danger-color);" id="amount-input">
            <span class="expense"><?= $data['amount_err'] ?></span>
        </div>

        <div class="form-group">
            <label for="description">Descrição</label>
            <input type="text" name="description" value="<?= $data['description'] ?>" placeholder="Ex: Almoço, Salário..." required>
            <span class="expense"><?= $data['description_err'] ?></span>
        </div>

        <div class="form-group">
            <label for="date">Data</label>
            <input type="date" name="date" value="<?= $data['date'] ?>" required>
        </div>

        <div class="form-group">
            <label for="category_id">Categoria</label>
            <select name="category_id" id="category_id">
                <option value="">Selecione uma categoria</option>
                <!-- Categories will be toggled via JS -->
                <?php foreach($data['categories_expense'] as $category): ?>
                    <option value="<?= $category->id ?>" class="opt-expense"><?= $category->name ?></option>
                <?php endforeach; ?>
                <?php foreach($data['categories_income'] as $category): ?>
                    <option value="<?= $category->id ?>" class="opt-income" style="display:none;"><?= $category->name ?></option>
                <?php endforeach; ?>
            </select>
            <span class="expense"><?= $data['category_err'] ?></span>
        </div>

        <div class="form-group">
            <label for="account_id">Conta</label>
            <select name="account_id">
                <option value="">Selecione uma conta</option>
                <?php foreach($data['accounts'] as $account): ?>
                    <option value="<?= $account->id ?>" <?= $data['account_id'] == $account->id ? 'selected' : '' ?>><?= $account->name ?> (R$ <?= number_format($account->current_balance, 2, ',', '.') ?>)</option>
                <?php endforeach; ?>
            </select>
            <span class="expense"><?= $data['account_err'] ?></span>
        </div>

        <div class="form-group">
            <label for="observation">Observação</label>
            <input type="text" name="observation" value="<?= $data['observation'] ?>">
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="paid" checked> Pago / Recebido
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
    </form>
</div>

<script>
function setType(type) {
    document.getElementById('type').value = type;

    // Toggle Active Class
    if (type === 'expense') {
        document.getElementById('btn-expense').classList.add('active', 'expense');
        document.getElementById('btn-income').classList.remove('active', 'income');
        document.getElementById('amount-input').style.color = 'var(--danger-color)';

        // Toggle Categories
        document.querySelectorAll('.opt-expense').forEach(el => el.style.display = 'block');
        document.querySelectorAll('.opt-income').forEach(el => el.style.display = 'none');
    } else {
        document.getElementById('btn-income').classList.add('active', 'income');
        document.getElementById('btn-expense').classList.remove('active', 'expense');
        document.getElementById('amount-input').style.color = 'var(--success-color)';

        // Toggle Categories
        document.querySelectorAll('.opt-expense').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.opt-income').forEach(el => el.style.display = 'block');
    }

    // Reset selection
    document.getElementById('category_id').value = '';
}
</script>

<?php require_once '../app/views/layouts/bottom_nav.php'; ?>
