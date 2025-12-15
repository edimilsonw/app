<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Transaction - Finance Duo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
        <div class="container">
             <a class="navbar-brand" href="/transactions"><i class="fas fa-arrow-left me-2"></i> Back</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-4">Add Transaction</h4>
                <form action="/transactions/store" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= \App\Core\CSRF::generate() ?>">

                    <div class="btn-group w-100 mb-3" role="group">
                        <input type="radio" class="btn-check" name="type" id="expense" value="expense" checked autocomplete="off">
                        <label class="btn btn-outline-danger" for="expense">Expense</label>

                        <input type="radio" class="btn-check" name="type" id="income" value="income" autocomplete="off">
                        <label class="btn btn-outline-success" for="income">Income</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category...</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?> (<?= ucfirst($cat['type']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control" placeholder="e.g. Groceries">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Account (Optional)</label>
                        <select name="origin_account" class="form-select">
                            <option value="">None</option>
                            <option value="Account A">Account A</option>
                            <option value="Account B">Account B</option>
                        </select>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="is_recurring" id="recurring">
                        <label class="form-check-label" for="recurring">
                            Monthly Recurring
                        </label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Save Transaction</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
