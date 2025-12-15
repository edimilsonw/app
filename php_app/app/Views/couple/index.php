<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Couple Setup - Finance Duo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="/dashboard">Finance Duo</a>
            <div class="d-flex">
                 <a href="/logout" class="text-white text-decoration-none">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4 text-center">
                        <h3 class="mb-4">Couple Link</h3>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <?php if ($is_linked): ?>
                            <div class="alert alert-success">
                                <h5>You are linked!</h5>
                                <p>Your couple code is: <strong><?= htmlspecialchars($code) ?></strong></p>
                                <p>Share this code with your partner if they haven't joined yet.</p>
                            </div>
                            <a href="/dashboard" class="btn btn-primary">Go to Dashboard</a>
                        <?php else: ?>
                            <div class="mb-5 border-bottom pb-4">
                                <h5>Invite Partner</h5>
                                <p class="text-muted">Create a new shared space and get a code to share.</p>
                                <form action="/couple/create" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= \App\Core\CSRF::generate() ?>">
                                    <button type="submit" class="btn btn-success btn-lg w-100">Create New Link</button>
                                </form>
                            </div>

                            <div>
                                <h5>Join Partner</h5>
                                <p class="text-muted">Enter the code provided by your partner.</p>
                                <form action="/couple/join" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= \App\Core\CSRF::generate() ?>">
                                    <div class="mb-3">
                                        <input type="text" name="code" class="form-control form-control-lg text-center text-uppercase" placeholder="ENTER CODE" required>
                                    </div>
                                    <button type="submit" class="btn btn-outline-primary w-100">Join Existing</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
