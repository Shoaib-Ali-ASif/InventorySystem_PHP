<?php


// Set timezone to Pakistan Standard Time
date_default_timezone_set('Asia/Karachi');
?>
<?php
$errors = array();

/*--------------------------------------------------------------*/
/* Function for Remove escapes special
/* characters in a string for use in an SQL statement
/*--------------------------------------------------------------*/
function real_escape($str)
{
  global $con;
  $escape = mysqli_real_escape_string($con, $str);
  return $escape;
}
/*--------------------------------------------------------------*/
/* Function for Remove html characters
/*--------------------------------------------------------------*/
function remove_junk($str)
{
  $str = nl2br($str);
  $str = htmlspecialchars(strip_tags($str, ENT_QUOTES));
  return $str;
}
/*--------------------------------------------------------------*/
/* Function for Uppercase first character
/*--------------------------------------------------------------*/
function first_character($str)
{
  $val = str_replace('-', " ", $str);
  $val = ucfirst($val);
  return $val;
}


/*--------------------------------------------------------------*/
/* Function for Checking input fields not empty
/*--------------------------------------------------------------*/
function validate_fields($var)
{
  global $errors;
  foreach ($var as $field) {
    $val = remove_junk($_POST[$field]);
    if (isset($val) && $val == '') {
      $errors = $field . " can't be blank.";
      return $errors;
    }
  }
}


/*--------------------------------------------------------------*/
/* Function for Display Session Message
   Ex echo displayt_msg($message);
/*--------------------------------------------------------------*/
function display_msg($msg = '')
{
  $output = array();
  if (!empty($msg)) {
    foreach ($msg as $key => $value) {
      $output = "<div class=\"alert alert-{$key}\">";
      $output .= "<a href=\"#\" class=\"close\" data-dismiss=\"alert\">&times;</a>";
      $output .= remove_junk(first_character($value));
      $output .= "</div>";
    }
    return $output;
  } else {
    return "";
  }
}
/*--------------------------------------------------------------*/
/* Function for redirect
/*--------------------------------------------------------------*/
function redirect($url, $permanent = false)
{
  if (headers_sent() === false) {
    header('Location: ' . $url, true, ($permanent === true) ? 301 : 302);
  }

  exit();
}
/*--------------------------------------------------------------*/
/* Function for find out total saleing price, buying price and profit
/*--------------------------------------------------------------*/
function total_price($totals)
{
  $sum = 0;
  $sub = 0;
  $profit = 0; // Initialize profit

  foreach ($totals as $total) {
    $sum += $total['total_saleing_price'];
    $sub += $total['total_buying_price'];
  }

  $profit = $sum - $sub;

  return [
    'total_sales' => $sum,
    'total_profit' => $profit
  ];
}
function find_all_sales_with_invoice()
{
  global $db;

  $sql = "SELECT 
                s.id,
                s.qty,
                s.price,
                s.date,
                p.name AS product_name,
                i.id AS invoice_id
            FROM sales s
            LEFT JOIN products p ON s.product_id = p.id
            LEFT JOIN invoices i ON s.id = i.sale_id
            ORDER BY s.id DESC";

  return find_by_sql($sql);
}



function find_all_invoices()
{
  global $db;

  $sql = "SELECT i.id, i.invoice_number, i.total_amount, i.created_at, ";
  $sql .= "s.qty, s.price, p.name ";
  $sql .= "FROM invoices i ";
  $sql .= "LEFT JOIN sales s ON s.id = i.sale_id ";
  $sql .= "LEFT JOIN products p ON p.id = s.product_id ";
  $sql .= "ORDER BY i.id DESC";

  return find_by_sql($sql);
}




/*--------------------------------------------------------------*/
/* Function for Readable date time
/*--------------------------------------------------------------*/
function read_date($str)
{
  if ($str) {
    date_default_timezone_set('Asia/Karachi'); // Set timezone
    return date('F j, Y, g:i:s a', strtotime($str));
  } else {
    return null;
  }
}

function make_date()
{
  date_default_timezone_set('Asia/Karachi'); // Set timezone
  return date("Y-m-d H:i:s");
}

/*--------------------------------------------------------------*/
/* Function for  Readable date time
/*--------------------------------------------------------------*/
function count_id()
{
  static $count = 1;
  return $count++;
}
/*--------------------------------------------------------------*/
/* Function for Creting random string
/*--------------------------------------------------------------*/
function randString($length = 5)
{
  $str = '';
  $cha = "0123456789abcdefghijklmnopqrstuvwxyz";

  for ($x = 0; $x < $length; $x++)
    $str .= $cha[mt_rand(0, strlen($cha))];
  return $str;
}
function find_products_by_name($name) {
    global $db;
    $name = $db->escape($name);

    $sql  = "SELECT p.id, p.name, p.quantity, p.buy_price, p.sale_price, ";
    $sql .= "p.media_id, p.expiry_date, p.date, c.name AS categorie, m.file_name AS image ";
    $sql .= "FROM products p ";
    $sql .= "LEFT JOIN categories c ON c.id = p.categorie_id ";
    $sql .= "LEFT JOIN media m ON m.id = p.media_id ";
    $sql .= "WHERE p.name LIKE '%{$name}%' ";
    $sql .= "ORDER BY p.id DESC";

    return find_by_sql($sql);
}



?>