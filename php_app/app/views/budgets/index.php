<?php require_once '../app/views/layouts/header.php'; ?>
<div class="card">
    <div class="header-flex">
        <h2>Orçamentos Mensais</h2>
        <div class="filters">
            <form action="<?php echo BASE_URL; ?>/budgets" method="get" class="filter-form">
                <select name="month" onchange="this.form.submit()">
                    <?php for($m=1; $m<=12; $m++): ?>
                        <option value="<?php echo $m; ?>" <?php echo $data['month'] == $m ? 'selected' : ''; ?>>
                            <?php echo date('F', mktime(0, 0, 0, $m, 10)); ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <select name="year" onchange="this.form.submit()">
                     <option value="2024" <?php echo $data['year'] == 2024 ? 'selected' : ''; ?>>2024</option>
                     <option value="2025" <?php echo $data['year'] == 2025 ? 'selected' : ''; ?>>2025</option>
                </select>
            </form>
        </div>
    </div>

    <ul class="budget-list">
        <?php foreach($data['budgets'] as $b): ?>
            <li class="budget-item">
                <div class="budget-info">
                    <span class="budget-cat"><?php echo $b['category_name']; ?></span>
                    <span class="budget-values">
                        R$ <?php echo number_format($b['spent'], 2, ',', '.'); ?> /
                        <?php if($b['limit'] > 0): ?>
                            R$ <?php echo number_format($b['limit'], 2, ',', '.'); ?>
                        <?php else: ?>
                            Sem limite
                        <?php endif; ?>
                    </span>
                </div>

                <?php if($b['limit'] > 0): ?>
                <div class="progress-bar-bg">
                    <div class="progress-bar <?php echo $b['percentage'] > 100 ? 'danger' : 'success'; ?>" style="width: <?php echo min($b['percentage'], 100); ?>%"></div>
                </div>
                <?php endif; ?>

                <form action="<?php echo BASE_URL; ?>/budgets" method="post" class="budget-form">
                    <input type="hidden" name="category_id" value="<?php echo $b['category_id']; ?>">
                    <input type="hidden" name="month" value="<?php echo $data['month']; ?>">
                    <input type="hidden" name="year" value="<?php echo $data['year']; ?>">
                    <div class="input-group">
                        <input type="number" step="0.01" name="amount" placeholder="Definir Limite" value="<?php echo $b['limit'] > 0 ? $b['limit'] : ''; ?>">
                        <button type="submit" class="btn btn-sm btn-primary">Ok</button>
                    </div>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php require_once '../app/views/layouts/footer.php'; ?>
