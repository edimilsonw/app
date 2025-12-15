<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budgets - Finance Duo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light pb-5">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
        <div class="container">
             <a class="navbar-brand" href="/dashboard"><i class="fas fa-wallet me-2"></i>Finance Duo</a>
             <div class="d-flex">
                 <a href="/dashboard" class="text-white me-3"><i class="fas fa-home"></i></a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
             <h4 class="mb-0">Monthly Budgets</h4>
             <form action="/budgets" method="GET" class="d-flex">
                 <input type="month" name="month" class="form-control form-control-sm" value="<?= $monthYear ?>" onchange="this.form.submit()">
             </form>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="/budgets/store" method="POST" class="row g-2">
                    <input type="hidden" name="csrf_token" value="<?= \App\Core\CSRF::generate() ?>">
                    <input type="hidden" name="month_year" value="<?= $monthYear ?>">
                    <div class="col-6">
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category...</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-4">
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="Limit" required>
                    </div>
                    <div class="col-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="list-group shadow-sm">
            <?php foreach ($budgets as $budget): ?>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><?= htmlspecialchars($budget['category_name']) ?></strong>
                    </div>
                    <div>
                        <span class="badge bg-primary rounded-pill">$<?= number_format($budget['amount'], 2) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($budgets)): ?>
                <div class="list-group-item text-center text-muted">No budgets set for this month.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
