<?php require_once '../app/views/layouts/header.php'; ?>

<div style="display: flex; flex-direction: column; justify-content: center; min-height: 90vh;">
    <div class="text-center mb-3">
        <h1 class="text-primary"><i class="fas fa-wallet"></i> Mobills Clone</h1>
        <p class="text-muted">Crie sua conta</p>
    </div>

    <div class="card">
        <form action="<?= BASE_URL ?>/auth/register" method="post">
            <div class="form-group">
                <label for="name">Nome</label>
                <input type="text" name="name" value="<?= $data['name'] ?>" required>
                <span class="expense"><?= $data['name_err'] ?></span>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" value="<?= $data['email'] ?>" required>
                <span class="expense"><?= $data['email_err'] ?></span>
            </div>
            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" name="password" value="<?= $data['password'] ?>" required>
                <span class="expense"><?= $data['password_err'] ?></span>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirmar Senha</label>
                <input type="password" name="confirm_password" value="<?= $data['confirm_password'] ?>" required>
                <span class="expense"><?= $data['confirm_password_err'] ?></span>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Cadastrar</button>
            </div>
        </form>
    </div>

    <div class="text-center">
        <p>Já tem uma conta? <a href="<?= BASE_URL ?>/auth/login">Faça Login</a></p>
    </div>
</div>

<?php require_once '../app/views/layouts/bottom_nav.php'; ?>
