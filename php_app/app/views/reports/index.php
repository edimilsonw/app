<?php require_once '../app/views/layouts/header.php'; ?>
<div class="card">
    <div class="header-flex">
        <h2>Relatórios</h2>
        <button onclick="window.print()" class="btn btn-sm btn-outline"><i class="fas fa-print"></i> PDF</button>
    </div>

    <div class="report-charts">
        <h3>Despesas por Categoria</h3>
        <div class="chart-container">
            <canvas id="expensesChart"></canvas>
        </div>

        <h3>Evolução do Saldo</h3>
        <div class="chart-container">
            <canvas id="balanceChart"></canvas>
        </div>
    </div>

    <div class="report-table-container">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Categoria</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['expenses_by_category'] as $cat): ?>
                <tr>
                    <td><?php echo $cat->category_name; ?></td>
                    <td>R$ <?php echo number_format($cat->total, 2, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('expensesChart').getContext('2d');
    const data = {
        labels: <?php echo $data['chart_labels']; ?>,
        datasets: [{
            label: 'Despesas por Categoria',
            data: <?php echo $data['chart_data']; ?>,
            backgroundColor: [
                '#FF6384',
                '#36A2EB',
                '#FFCE56',
                '#4BC0C0',
                '#9966FF',
                '#FF9F40'
            ]
        }]
    };

    new Chart(ctx, {
        type: 'pie',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Line Chart
    const ctxLine = document.getElementById('balanceChart').getContext('2d');
    const dataLine = {
        labels: <?php echo $data['line_labels']; ?>,
        datasets: [{
            label: 'Saldo Mensal',
            data: <?php echo $data['line_data']; ?>,
            borderColor: '#4a90e2',
            tension: 0.1,
            fill: false
        }]
    };

    new Chart(ctxLine, {
        type: 'line',
        data: dataLine,
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
});
</script>
<?php require_once '../app/views/layouts/footer.php'; ?>
