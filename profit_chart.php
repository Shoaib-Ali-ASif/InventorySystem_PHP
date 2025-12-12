<?php
$page_title = 'Monthly Profit Charts';
require_once('includes/load.php');
page_require_level(2);

// Fetch monthly profit data
$query = "
    SELECT 
        DATE_FORMAT(date, '%Y-%m') AS month,
        SUM((sale_price - buy_price) * quantity) AS profit
    FROM products
    GROUP BY DATE_FORMAT(date, '%Y-%m')
    ORDER BY month ASC
";
$result = $db->query($query);

$months = [];
$profits = [];
$total_profit = 0;

while ($row = $db->fetch_assoc($result)) {
    $months[] = $row['month'];
    $profit_value = round($row['profit'], 2);
    $profits[] = $profit_value;
    $total_profit += $profit_value;
}

// Determine profit or loss text
$status_text = ($total_profit >= 0) 
    ? "Total Profit: " . number_format($total_profit, 2)
    : "Total Loss: " . number_format($total_profit, 2);
?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-stats"></span> Monthly Profit Charts</strong>
      </div>

      <div class="panel-body">
        
        <!-- Two charts side by side -->
        <div style="display: flex; justify-content: space-evenly; align-items: center; flex-wrap: wrap;">

          <!-- PIE CHART -->
          <div style="text-align: center;">
            <h4>Profit Pie Chart</h4>
            <canvas id="profitPieChart" style="max-width: 250px; max-height: 250px;"></canvas>
          </div>

          <!-- LINE CHART -->
          <div style="text-align: center;">
            <h4>Profit Line Graph</h4>
            <canvas id="profitLineChart" style="max-width: 450px;"></canvas>
          </div>

        </div>

        <!-- TOTAL PROFIT/LOSS LINE -->
        <hr>
        <h4 style="text-align: center; margin-top: 10px;">
          <?php echo $status_text; ?>
        </h4>

      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Pass PHP arrays to JS
const labels = <?php echo json_encode($months); ?>;
const data = <?php echo json_encode($profits); ?>;

// ------ PIE CHART ------
const pieCtx = document.getElementById('profitPieChart').getContext('2d');
new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: labels,
        datasets: [{
            label: "Monthly Profit",
            data: data,
            backgroundColor: [
                "#FF6384", "#36A2EB", "#FFCE56",
                "#4BC0C0", "#9966FF", "#FF9F40",
                "#66FF66", "#FF6666", "#6699FF",
                "#CC99FF", "#FFCC99", "#99CC00"
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }
    }
});

// ------ LINE CHART ------
const lineCtx = document.getElementById('profitLineChart').getContext('2d');
new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: "Monthly Profit",
            data: data,
            borderColor: "#36A2EB",
            borderWidth: 2,
            fill: false,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

<?php include_once('layouts/footer.php'); ?>
