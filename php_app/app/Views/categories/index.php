<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Finance Duo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light pb-5">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/dashboard"><i class="fas fa-wallet me-2"></i>Finance Duo</a>
             <div class="d-flex">
                 <a href="/dashboard" class="text-white me-3"><i class="fas fa-home"></i></a>
                 <a href="/transactions" class="text-white me-3"><i class="fas fa-list"></i></a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h4 class="mb-3">Manage Categories</h4>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="/categories/store" method="POST" class="row g-2">
                    <input type="hidden" name="csrf_token" value="<?= \App\Core\CSRF::generate() ?>">
                    <div class="col-6">
                        <input type="text" name="name" class="form-control" placeholder="New Category Name" required>
                    </div>
                    <div class="col-4">
                        <select name="type" class="form-select">
                            <option value="expense">Expense</option>
                            <option value="income">Income</option>
                        </select>
                    </div>
                    <div class="col-2">
                        <button type="submit" class="btn btn-success w-100"><i class="fas fa-plus"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="list-group shadow-sm">
            <?php foreach ($categories as $cat): ?>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <?php if ($cat['type'] == 'income'): ?>
                            <span class="badge bg-success me-2">In</span>
                        <?php else: ?>
                            <span class="badge bg-danger me-2">Out</span>
                        <?php endif; ?>
                        <?= htmlspecialchars($cat['name']) ?>
                    </div>
                    <?php if ($cat['couple_id']): // Only delete custom ones ?>
                        <form action="/categories/delete" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?');">
                            <input type="hidden" name="csrf_token" value="<?= \App\Core\CSRF::generate() ?>">
                            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
