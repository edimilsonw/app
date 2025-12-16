<?php require_once '../app/views/layouts/header.php'; ?>

<div style="display: flex; flex-direction: column; justify-content: center; height: 90vh;">
    <div class="text-center mb-3">
        <h1 class="text-primary"><i class="fas fa-wallet"></i> Mobills Clone</h1>
        <p class="text-muted">Gerencie suas finanças de forma simples</p>
    </div>

    <div class="card">
        <h2 class="text-center mb-3">Login</h2>
        <form action="<?= BASE_URL ?>/auth/login" method="post">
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
                <button type="submit" class="btn btn-primary">Entrar</button>
            </div>
        </form>
    </div>

    <div class="text-center">
        <p>Não tem uma conta? <a href="<?= BASE_URL ?>/auth/register">Cadastre-se</a></p>
    </div>
</div>

<?php require_once '../app/views/layouts/bottom_nav.php'; ?>
