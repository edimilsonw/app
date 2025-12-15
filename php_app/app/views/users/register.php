<?php require_once '../app/views/layouts/header.php'; ?>
<div class="card auth-card">
    <h2>Registrar</h2>
    <form action="<?php echo BASE_URL; ?>/users/register" method="post">
        <div class="form-group">
            <label>Nome</label>
            <input type="text" name="name" class="form-control <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['name']; ?>">
            <span class="invalid-feedback"><?php echo $data['name_err']; ?></span>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>">
            <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
        </div>
        <div class="form-group">
            <label>Senha</label>
            <input type="password" name="password" class="form-control <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['password']; ?>">
            <span class="invalid-feedback"><?php echo $data['password_err']; ?></span>
        </div>
        <div class="form-group">
            <label>Confirmar Senha</label>
            <input type="password" name="confirm_password" class="form-control <?php echo (!empty($data['confirm_password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['confirm_password']; ?>">
            <span class="invalid-feedback"><?php echo $data['confirm_password_err']; ?></span>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-block">Registrar</button>
        </div>
        <p class="text-center"><a href="<?php echo BASE_URL; ?>/users/login">Já tem conta? Login</a></p>
    </form>
</div>
<?php require_once '../app/views/layouts/footer.php'; ?>
