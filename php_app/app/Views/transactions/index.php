<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions - Finance Duo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .fab {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            font-size: 24px;
            z-index: 1000;
        }
    </style>
</head>
<body class="bg-light pb-5">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
        <div class="container">
             <a class="navbar-brand" href="/dashboard"><i class="fas fa-wallet me-2"></i>Finance Duo</a>
             <div class="d-flex">
                 <a href="/dashboard" class="text-white me-3"><i class="fas fa-home"></i></a>
                 <a href="/categories" class="text-white me-3"><i class="fas fa-tags"></i></a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Summary Cards -->
        <div class="row mb-4 g-2">
            <div class="col-4">
                <div class="card text-center border-success mb-3 h-100">
                     <div class="card-body p-2">
                        <small class="text-muted">In</small>
                        <h6 class="text-success mb-0">$<?= number_format($summary['income'], 0) ?></h6>
                     </div>
                </div>
            </div>
             <div class="col-4">
                <div class="card text-center border-danger mb-3 h-100">
                     <div class="card-body p-2">
                        <small class="text-muted">Out</small>
                        <h6 class="text-danger mb-0">$<?= number_format($summary['expense'], 0) ?></h6>
                     </div>
                </div>
            </div>
             <div class="col-4">
                <div class="card text-center border-primary mb-3 h-100">
                     <div class="card-body p-2">
                        <small class="text-muted">Balance</small>
                        <h6 class="text-primary mb-0">$<?= number_format($summary['balance'], 0) ?></h6>
                     </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card shadow-sm mb-4">
            <div class="card-body p-3">
                <form action="/transactions" method="GET" class="row g-2">
                    <div class="col-6">
                        <input type="month" name="month" class="form-control form-control-sm" value="<?= $filters['month'] ?>" onchange="this.form.submit()">
                    </div>
                    <div class="col-6">
                         <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $filters['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <!-- Transactions List -->
        <div class="list-group shadow-sm mb-5">
            <?php foreach ($transactions as $t): ?>
                <div class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1"><?= htmlspecialchars($t['category_name']) ?></h6>
                        <small class="<?= $t['type'] == 'income' ? 'text-success' : 'text-danger' ?>">
                            <?= $t['type'] == 'income' ? '+' : '-' ?>$<?= number_format($t['amount'], 2) ?>
                        </small>
                    </div>
                    <p class="mb-1 text-muted small"><?= htmlspecialchars($t['description']) ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                         <small class="text-muted fst-italic">
                            <?= date('d M', strtotime($t['date'])) ?> • <?= htmlspecialchars($t['user_name']) ?>
                            <?php if ($t['origin_account']): ?>
                                • <?= htmlspecialchars($t['origin_account']) ?>
                            <?php endif; ?>
                         </small>
                         <form action="/transactions/delete" method="POST" class="d-inline" onsubmit="return confirm('Delete?');">
                             <input type="hidden" name="csrf_token" value="<?= \App\Core\CSRF::generate() ?>">
                             <input type="hidden" name="id" value="<?= $t['id'] ?>">
                             <button type="submit" class="btn btn-link text-danger p-0 border-0"><i class="fas fa-trash"></i></button>
                         </form>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($transactions)): ?>
                <div class="list-group-item text-center p-4 text-muted">
                    No transactions found for this period.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Floating Action Button -->
    <a href="/transactions/create" class="btn btn-primary fab">
        <i class="fas fa-plus"></i>
    </a>
</body>
</html>
