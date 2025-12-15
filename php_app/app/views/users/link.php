<?php require_once '../app/views/layouts/header.php'; ?>
<div class="card">
    <h2>Vincular Conta</h2>
    <p>Insira o código recebido do seu parceiro(a):</p>
    <?php if(isset($data['error'])): ?>
        <div class="alert alert-danger"><?php echo $data['error']; ?></div>
    <?php endif; ?>
    <form action="<?php echo BASE_URL; ?>/users/link" method="post">
        <div class="form-group">
            <label>Código do Convite</label>
            <input type="text" name="code" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Vincular</button>
    </form>
</div>
<?php require_once '../app/views/layouts/footer.php'; ?>
