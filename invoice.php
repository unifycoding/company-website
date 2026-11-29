<?php
// Default contracts
$contracts = [
    "origami" => ["rate" => 33.00]
];

// Month & Year
$monthName = ucfirst(strtolower($_REQUEST['month'] ?? date('F')));
$year      = $_REQUEST['year'] ?? date('Y');

// Date helpers
$monthNumber = date("m", strtotime($monthName));
$yearShort   = date('y', strtotime($year));
$today       = date("M j, Y", strtotime("last day of $monthName $year"));
$first_day   = date("m/d/Y", strtotime("first day of $monthName $year"));
$last_day    = date("m/d/Y", strtotime("last day of $monthName $year"));
$due_date    = date("M j, Y", strtotime("10 $monthName $year +1 month"));

// Inputs with defaults
$from          = $_REQUEST['from'] ?? $first_day;
$to            = $_REQUEST['to'] ?? $last_day;
$hours         = $_REQUEST['hours'] ?? 120;
$client        = $_REQUEST['client'] ?? "origami";
$rate          = $_REQUEST['rate'] ?? $contracts[$client]['rate'];
$invoice_number= $_REQUEST['invoice_number'] ?? "$monthNumber$yearShort-01";

// Amount formatting
$amount          = number_format($hours * $rate, 2);
$currency_symbol = "$";
$amount_in_format= $currency_symbol . $amount;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $invoice_number ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; max-width: 800px; margin: auto; color: #333;
               -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        h1,h2 { text-align: center; }
        .section { margin-bottom: 15px; }
        .from-to { display: flex; justify-content: space-between; }
        .box { width: 48%; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th,td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        .total { text-align: right; }
        .bold { font-weight: bold; }
        .remit { margin-top: 40px; font-size: 0.95em; }
        p { font-size: 13px; }
        .table-no-style { margin-top: 0; border: 0; padding: 0; }
        .table-no-style td { border: 0; vertical-align: top; font-size: 13px; }
        .table-no-style .title-td { background-color: #e3e3e3; text-align: center; letter-spacing: 2px; font-weight: 700; padding: 10px; }
        .table-inner td { padding: 0; }
        .table-description th { background-color: #e3e3e3; }
        .table-description td, .table-description th { font-size: 13px; }
    </style>
</head>
<body>
    <div class="section from-to">
        <table class="table-no-style">
            <tr>
                <td>
                    <div class="box" style="width:100%">
                        <table class="table-no-style">
                            <tr>
                                <td style="width: 50px;"><b>From:</b></td>
                                <td>
                                    Unify Coding<br>
                                    Sachin Kumar<br>
                                    1851/686<br>
                                    Nahan House Block-1<br>
                                    Ambala, 134003<br>
                                    India<br>
                                    GST ID: <b>06EFIPK5991B1ZB</b>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="box" style="width:100%">
                        <table class="table-no-style">
                            <tr>
                                <td style="width: 50px;"><b>Bill to:</b></td>
                                <td>
                                    Origami Information Systems LTD<br>
                                    Atiri Yeda 14<br>
                                    Kfar-saba, 44281<br>
                                    Israel
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>
        <div class="box">
            <table class="table-no-style">
                <tr><td class="title-td">INVOICE</td></tr>
                <tr>
                    <td>
                        <table class="table-no-style table-inner">
                            <tr><td>INVOICE:</td><td>#<?= $invoice_number ?></td></tr>
                            <tr><td>DATE:</td><td><?= $today ?></td></tr>
                            <tr><td><b>DUE DATE:</b></td><td><b><?= $due_date ?></b></td></tr>
                            <tr><td>TOTAL AMOUNT:</td><td><?= $amount_in_format ?></td></tr>
                            <tr><td><b>TOTAL DUE:</b></td><td><b><?= $amount_in_format ?></b></td></tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="section">
        <table class="table-description">
            <thead>
                <tr>
                    <th>Description / Memo</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Full Stack development service - <?= $hours ?> hrs @ <?=$currency_symbol?><?= $rate ?>/hr - <?=$from?> - <?=$to?></td>
                    <td style="text-align: right;"><?= $amount_in_format ?></td>
                </tr>
                <tr>
                    <td>TOTAL AMOUNT:</td>
                    <td style="text-align: right;"><?= $amount_in_format ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="remit">
        <table class="table-no-style">
            <tr><td colspan="2" style="height: 30px;"></td></tr>
            <tr>
                <td style="width: 270px;">
                    <table class="table-no-style">
                        <tr><td class="title-td">BANK DETAILS:</td></tr>
                        <tr>
                            <td>
                                Bank Name: HDFC<br>
                                Account Number: 50200071184967<br>
                                Account Holder Name: Sachin Kumar<br>
                                IFSC Code: HDFC0003988<br>
                                Branch Code: 003988<br>
                                SWIFT Code: HDFCINBBXXX<br>
                            </td>
                        </tr>
                    </table>
                </td>
                <td></td>
            </tr>
        </table>
    </div>
</body>
</html>
