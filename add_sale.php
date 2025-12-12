<?php
$page_title = 'Add Sale';
require_once('includes/load.php');
page_require_level(3);

if (isset($_POST['add_sale'])) {

  $req_fields = array('s_id', 'quantity', 'price', 'total', 'date');
  validate_fields($req_fields);

  if (empty($errors)) {

    $p_id = $db->escape((int) $_POST['s_id']);
    $s_qty = $db->escape((int) $_POST['quantity']);
    $s_price = $db->escape($_POST['price']);
    $s_total = $db->escape($_POST['total']);
    $date = $db->escape($_POST['date']);
    $s_date = make_date();

    // Insert the sale
    $sql = "INSERT INTO sales (product_id, qty, price, date) VALUES ";
    $sql .= "('{$p_id}','{$s_qty}','{$s_price}','{$s_date}')";

    if ($db->query($sql)) {

      $sale_id = $db->insert_id();
      update_product_qty($s_qty, $p_id);

      // ---------- CREATE INVOICE ----------
      $invoice_number = generate_invoice_number();

      $sql_inv = "
        INSERT INTO invoices (invoice_number, sale_id, total_amount)
        VALUES ('{$invoice_number}', '{$sale_id}', '{$s_total}')
      ";
      $db->query($sql_inv);

      $invoice_id = $db->insert_id();

      // ---------- INSERT INVOICE ITEMS ----------
      $sql_items = "
        INSERT INTO invoice_items (invoice_id, product_id, qty, price, total)
        VALUES ('{$invoice_id}','{$p_id}','{$s_qty}','{$s_price}','{$s_total}')
      ";
      $db->query($sql_items);

      /* ---------------------------------------------------------
         🔥 AUDIT LOG — SALE ADDED
      ---------------------------------------------------------- */
      $user = current_user();

      $log_details = [
        "product_id" => $p_id,
        "qty" => $s_qty,
        "price" => $s_price,
        "total" => $s_total,
        "date" => $date,
        "generated_date" => $s_date,
        "invoice_number" => $invoice_number,
        "invoice_id" => $invoice_id
      ];

      audit_log(
        $db,
        $user['id'],          // user making the sale
        "Added Sale",         // action
        "sale",               // entity type
        $sale_id,             // sale ID
        json_encode($log_details)
      );
      /* --------------------------------------------------------- */

      $session->msg('s', "Sale + Invoice created successfully!");
      redirect('add_sale.php', false);

    } else {
      $session->msg('d', 'Failed to add sale.');
      redirect('add_sale.php', false);
    }

  } else {
    $session->msg("d", $errors);
    redirect('add_sale.php', false);
  }
}
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-6">
    <?php echo display_msg($msg); ?>
    <form method="post" action="ajax.php" autocomplete="off" id="sug-form">
      <div class="form-group">
        <div class="input-group">
          <span class="input-group-btn">
            <button type="submit" class="btn btn-primary">Find It</button>
          </span>
          <input type="text" id="sug_input" class="form-control" name="title" placeholder="Search for product name">

        </div>
        <div id="result" class="list-group"></div>
      </div>
    </form>
  </div>
</div>
<div class="row">

  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
          <span class="glyphicon glyphicon-th"></span>
          <span>Sale Edit</span>
        </strong>
        <a href="sales.php" class="btn btn-default btn-sm pull-right" style="margin-top:-5px;">
          <span class="glyphicon glyphicon-arrow-left"></span> Back
        </a>
      </div>
      <div class="panel-body">
        <form method="post" action="add_sale.php">
          <table class="table table-bordered">
            <thead>
              <th> Item </th>
              <th> Price </th>
              <th> Qty </th>
              <th> Total </th>
              <th> Date</th>
              <th> Action</th>
            </thead>
            <tbody id="product_info"> </tbody>
          </table>
        </form>
      </div>
    </div>
  </div>

</div>

<?php include_once('layouts/footer.php'); ?>