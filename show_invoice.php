<?php
require_once('includes/load.php');
page_require_level(3);

if (!isset($_GET['id'])) {
  die("Invoice ID missing!");
}

$invoice_id = (int) $_GET['id'];
$invoice = find_by_id('invoices', $invoice_id);

if (!$invoice) {
  die("Invoice not found!");
}

// Fetch sale
$sale = find_by_id('sales', $invoice['sale_id']);
if (!$sale) {
  die("Sale record not found! (sale_id = {$invoice['sale_id']})");
}

include_once('layouts/header.php');
?>

<div class="panel panel-default">
  <div class="panel-heading">
    <strong>Invoice #<?php echo $invoice['invoice_number']; ?></strong>
  </div>

  <div class="panel-body">
    <p><strong>Date:<?php echo $invoice['created_at']; ?> </p>

    <hr>

    <table class="table table-bordered">
      <tr>
        <th>Quantity</th>
        <td><?php echo $sale['qty']; ?></td>
      </tr>
      <tr>
        <th>Price</th>
        <td><?php echo number_format($sale['price'], 2); ?></td>
      </tr>
      <tr>
        <th>Total Amount</th>
        <td><strong><?php echo number_format($invoice['total_amount'], 2); ?></strong></td>
      </tr>
    </table>

  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
