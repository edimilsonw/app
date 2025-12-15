<?php require_once '../app/views/layouts/header.php'; ?>
<div class="card">
    <h2>Novo Lançamento (<?php echo $data['type'] == 'income' ? 'Entrada' : 'Saída'; ?>)</h2>
    <form action="<?php echo BASE_URL; ?>/transactions/add" method="post">
        <input type="hidden" name="type" value="<?php echo $data['type']; ?>">

        <div class="form-group">
            <label>Valor (R$)</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Data</label>
            <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="form-group">
            <label>Categoria</label>
            <select name="category_id" class="form-control" required>
                <?php foreach($data['categories'] as $cat): ?>
                    <?php if($cat->type == $data['type']): ?>
                        <option value="<?php echo $cat->id; ?>"><?php echo $cat->name; ?></option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Descrição</label>
            <input type="text" name="description" class="form-control">
        </div>

        <div class="form-group checkbox-group">
            <input type="checkbox" name="is_recurring" id="is_recurring">
            <label for="is_recurring">Repetir mensalmente</label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-block">Salvar</button>
            <a href="<?php echo BASE_URL; ?>/dashboard" class="btn btn-secondary btn-block">Cancelar</a>
        </div>
    </form>
</div>
<?php require_once '../app/views/layouts/footer.php'; ?>
