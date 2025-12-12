<?php
require_once('includes/load.php');
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

if (!isset($_GET['id'])) {
    die("Invoice ID missing!");
}

$invoice_id = (int)$_GET['id'];

// Fetch invoice
$invoice = find_by_id('invoices', $invoice_id);

if (!$invoice) {
    die("Invoice not found!");
}

$sale = find_by_id('sales', $invoice['sale_id']);
$product = find_by_id('products', $sale['product_id']);

// HTML for PDF
$html = '
<h2 style="text-align:center;">INVOICE</h2>
<hr>
<p><strong>Invoice Number:</strong> '.$invoice['invoice_number'].'</p>
<p><strong>Date:</strong> '.$invoice['created_at'].'</p>
<hr>

<table width="100%" border="1" cellspacing="0" cellpadding="5">
<tr>
    <th>Product</th>
    <th>Qty</th>
    <th>Price</th>
    <th>Total</th>
</tr>
<tr>
    <td>'.$product['name'].'</td>
    <td>'.$sale['qty'].'</td>
    <td>'.$sale['price'].'</td>
    <td>'.$invoice['total_amount'].'</td>
</tr>
</table>

<h3 style="text-align:right;">Grand Total: '.$invoice['total_amount'].'</h3>
';

// Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Download PDF
$dompdf->stream("Invoice_".$invoice['invoice_number'].".pdf");
?>

