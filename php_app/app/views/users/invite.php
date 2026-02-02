<?php require_once '../app/views/layouts/header.php'; ?>
<div class="card">
    <h2>Convite</h2>
    <p>Envie este código para o seu parceiro(a) para vincularem as contas:</p>
    <div class="invite-code">
        <?php echo $data['code']; ?>
    </div>
    <form action="<?php echo BASE_URL; ?>/users/invite" method="post">
        <button type="submit" class="btn btn-secondary btn-block">Gerar Novo Código</button>
    </form>
</div>
<?php require_once '../app/views/layouts/footer.php'; ?>
