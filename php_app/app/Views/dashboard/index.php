<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Finance Duo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            <a class="navbar-brand" href="#"><i class="fas fa-wallet me-2"></i>Finance Duo</a>
            <div class="d-flex">
                 <a href="/transactions" class="text-white me-3"><i class="fas fa-list"></i></a>
                 <a href="/reports/pdf" class="text-white" target="_blank"><i class="fas fa-file-pdf"></i></a>
                 <div class="dropdown ms-3">
                    <a href="#" class="text-white text-decoration-none dropdown-toggle" id="userMenu" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                         <li><a class="dropdown-item" href="/couple">Link Partner</a></li>
                         <li><a class="dropdown-item" href="/logout">Logout</a></li>
                    </ul>
                 </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Summary Cards -->
        <div class="row mb-4 g-2">
            <div class="col-4">
                <div class="card text-center border-success shadow-sm h-100">
                     <div class="card-body p-2">
                        <small class="text-muted">In</small>
                        <h6 class="text-success mb-0">$<?= number_format($summary['income'], 0) ?></h6>
                     </div>
                </div>
            </div>
             <div class="col-4">
                <div class="card text-center border-danger shadow-sm h-100">
                     <div class="card-body p-2">
                        <small class="text-muted">Out</small>
                        <h6 class="text-danger mb-0">$<?= number_format($summary['expense'], 0) ?></h6>
                     </div>
                </div>
            </div>
             <div class="col-4">
                <div class="card text-center border-primary shadow-sm h-100">
                     <div class="card-body p-2">
                        <small class="text-muted">Bal</small>
                        <h6 class="text-primary mb-0">$<?= number_format($summary['balance'], 0) ?></h6>
                     </div>
                </div>
            </div>
        </div>

        <!-- Budget Progress -->
        <?php if (!empty($budgetProgress)): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0">Budget Goals (<?= date('M') ?>)</h6>
                <a href="/budgets" class="small text-decoration-none">Manage</a>
            </div>
            <div class="card-body">
                <?php foreach ($budgetProgress as $bp): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><?= htmlspecialchars($bp['name']) ?></span>
                            <span class="<?= $bp['status'] == 'danger' ? 'text-danger fw-bold' : '' ?>">
                                $<?= number_format($bp['spent'], 0) ?> / $<?= number_format($bp['limit'], 0) ?>
                            </span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-<?= $bp['status'] ?>" role="progressbar" style="width: <?= $bp['percent'] ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Charts -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">Expenses by Category</div>
                    <div class="card-body">
                         <canvas id="expenseChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                 <div class="card shadow-sm">
                    <div class="card-header bg-white">Balance Evolution</div>
                    <div class="card-body">
                         <canvas id="balanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <a href="/transactions/create" class="btn btn-primary fab">
        <i class="fas fa-plus"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Expense Pie Chart
        const ctxPie = document.getElementById('expenseChart').getContext('2d');
        const expenseData = <?= json_encode($categoryExpenses) ?>;
        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: expenseData.map(d => d.name),
                datasets: [{
                    data: expenseData.map(d => d.total),
                    backgroundColor: [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'
                    ]
                }]
            }
        });

        // Balance Line Chart
        const ctxLine = document.getElementById('balanceChart').getContext('2d');
        const balanceData = <?= json_encode($monthlyBalances) ?>;
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: balanceData.map(d => d.month),
                datasets: [{
                    label: 'Net Balance',
                    data: balanceData.map(d => d.net_amount),
                    borderColor: '#4BC0C0',
                    tension: 0.1,
                    fill: false
                }]
            }
        });
    </script>
</body>
</html>
