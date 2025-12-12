<?php
require_once('includes/load.php');
page_require_level(3); // make sure only authorized users can delete

if (!isset($_GET['id'])) {
    $session->msg('d', 'Missing invoice ID.');
    redirect('invoices.php');
}

$invoice_id = (int)$_GET['id'];

// Check if invoice exists
$invoice = find_by_id('invoices', $invoice_id);
if (!$invoice) {
    $session->msg('d', 'Invoice not found.');
    redirect('invoices.php');
}

// Optional: Delete invoice items first (if you have invoice_items table)
$db->query("DELETE FROM invoice_items WHERE invoice_id = {$invoice_id}");

// Delete invoice
if ($db->query("DELETE FROM invoices WHERE id = {$invoice_id}")) {
    $session->msg('s', 'Invoice deleted successfully.');
} else {
    $session->msg('d', 'Failed to delete invoice.');
}

redirect('invoices.php');
