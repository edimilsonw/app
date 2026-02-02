<?php require_once '../app/views/layouts/header.php'; ?>
<div class="card">
    <h2>Categorias</h2>

    <div class="add-category-form">
        <h3>Nova Categoria</h3>
        <form action="<?php echo BASE_URL; ?>/categories/add" method="post" class="inline-form">
            <input type="text" name="name" placeholder="Nome" required>
            <select name="type">
                <option value="expense">Saída</option>
                <option value="income">Entrada</option>
            </select>
            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i></button>
        </form>
    </div>

    <ul class="category-list">
        <?php foreach($data['categories'] as $cat): ?>
            <li class="category-item">
                <span class="cat-name <?php echo $cat->type; ?>"><?php echo $cat->name; ?></span>
                <?php if($cat->user_id == $_SESSION['user_id']): ?>
                    <a href="<?php echo BASE_URL; ?>/categories/delete/<?php echo $cat->id; ?>" class="delete-btn" onclick="return confirm('Tem certeza?')"><i class="fas fa-trash"></i></a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php require_once '../app/views/layouts/footer.php'; ?>
