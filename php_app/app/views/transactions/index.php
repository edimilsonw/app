<?php require_once '../app/views/layouts/header.php'; ?>
<div class="card">
    <div class="header-flex">
        <h2>Transações</h2>
        <div class="filters">
            <form action="<?php echo BASE_URL; ?>/transactions" method="get" class="filter-form">
                <select name="month" onchange="this.form.submit()">
                    <?php for($m=1; $m<=12; $m++): ?>
                        <option value="<?php echo $m; ?>" <?php echo $data['filters']['month'] == $m ? 'selected' : ''; ?>>
                            <?php echo date('F', mktime(0, 0, 0, $m, 10)); ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <select name="year" onchange="this.form.submit()">
                    <option value="2024" <?php echo $data['filters']['year'] == 2024 ? 'selected' : ''; ?>>2024</option>
                    <option value="2025" <?php echo $data['filters']['year'] == 2025 ? 'selected' : ''; ?>>2025</option>
                </select>
            </form>
        </div>
    </div>

    <ul class="transaction-list full-list">
        <?php foreach($data['transactions'] as $t): ?>
            <li class="transaction-item <?php echo $t->type; ?>">
                <div class="date-badge">
                    <span class="day"><?php echo date('d', strtotime($t->date)); ?></span>
                    <span class="month"><?php echo date('M', strtotime($t->date)); ?></span>
                </div>
                <div class="info">
                    <span class="category"><?php echo $t->category_name; ?></span>
                    <span class="desc"><?php echo $t->description; ?></span>
                    <small><?php echo $t->user_name; ?></small>
                </div>
                <div class="amount-actions">
                    <div class="amount">
                        R$ <?php echo number_format($t->amount, 2, ',', '.'); ?>
                    </div>
                    <?php if($_SESSION['user_id'] == $t->user_id): ?>
                    <a href="<?php echo BASE_URL; ?>/transactions/delete/<?php echo $t->id; ?>" class="delete-btn" onclick="return confirm('Tem certeza?')"><i class="fas fa-trash"></i></a>
                    <?php endif; ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php require_once '../app/views/layouts/footer.php'; ?>
