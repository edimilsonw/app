<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Transaction;
use Dompdf\Dompdf;

class ReportController extends Controller {
    public function pdf() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        $coupleId = $_SESSION['couple_id'] ?? null;
        if (!$coupleId) {
             die("No couple linked");
        }

        $month = $_GET['month'] ?? date('Y-m');
        $transactionModel = new Transaction();
        $transactions = $transactionModel->getAll($coupleId, ['month' => $month]);
        $summary = $transactionModel->getSummary($coupleId, $month);

        $html = "
            <h1>Monthly Financial Report</h1>
            <h3>Period: {$month}</h3>
            <hr>
            <table>
                <tr>
                    <td><strong>Income:</strong> $" . number_format($summary['income'], 2) . "</td>
                    <td><strong>Expense:</strong> $" . number_format($summary['expense'], 2) . "</td>
                    <td><strong>Balance:</strong> $" . number_format($summary['balance'], 2) . "</td>
                </tr>
            </table>
            <br>
            <table border='1' cellspacing='0' cellpadding='5' width='100%'>
                <thead>
                    <tr style='background-color: #eee;'>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Description</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>";

        foreach ($transactions as $t) {
            $color = $t['type'] == 'income' ? 'green' : 'red';
            $html .= "
                <tr>
                    <td>{$t['date']}</td>
                    <td>{$t['category_name']}</td>
                    <td style='color:{$color}'>{$t['type']}</td>
                    <td>$" . number_format($t['amount'], 2) . "</td>
                    <td>{$t['description']}</td>
                    <td>{$t['user_name']}</td>
                </tr>
            ";
        }

        $html .= "</tbody></table>";

        // Generate PDF
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("report-{$month}.pdf", ["Attachment" => false]);
    }
}
