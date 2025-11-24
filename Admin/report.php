<?php

include '../Includes/dbcon.php';
include '../Includes/session.php'; // Assuming session2 has student info

// Logic to classify students
// Attendance rule: let's say attendance_status = 1 means present, 0 means absent
// Good attendance = >=75% present
// Marks fail = <50
$students = [];
$sql = "
SELECT s.st_Id, s.firstName, s.lastName, 
       AVG(m.marks) AS avg_marks,
       SUM(a.attend_status = '1') / COUNT(a.attend_id) * 100 AS attendance_rate
FROM tblstudents s
LEFT JOIN marks m ON s.st_Id = m.st_Id
LEFT JOIN tblattendance a ON s.st_Id = a.st_Id
GROUP BY s.st_Id
";

$result = $conn->query($sql);
$red_flag = [];
$yellow_flag = [];

while ($row = $result->fetch_assoc()) {
    $marks = floatval($row['avg_marks']);
    $attendance = floatval($row['attendance_rate']);

    if ($marks < 50 && $attendance >= 75) {
        // Red flag
        $red_flag[] = $row['firstName'] . " " . $row['lastName'];
    } elseif ($marks < 50 && $attendance < 75) {
        // Yellow flag
        $yellow_flag[] = $row['firstName'] . " " . $row['lastName'];
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Analitics - UGHE</title>
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="css/ruang-admin.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body id="page-top">
  <div id="wrapper">
    <?php include "Includes/sidebar.php"; ?>
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <?php include "Includes/topbar.php"; ?>

        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Report Analitics</h1>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3">

    <style>
        .chart-container {
            width: 70%;
            margin: auto;
        }
        h2 {
            text-align: center;
            font-family: Arial, sans-serif;
        }
        p {
            text-align: center;
            color: #444;
        }
    </style>
</head>
<body>

<h2>Student Performance & Attendance Analysis</h2>
<p>
    <strong>Red Flag:</strong> Failed marks but good attendance — needs urgent academic help.<br>
    <strong>Yellow Flag:</strong> Failed marks and poor attendance — needs both academic & attendance improvement.
</p>

<div class="chart-container">
    <canvas id="flagChart"></canvas>
</div>

<script>
const ctx = document.getElementById('flagChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Red Flag (Urgent Help)', 'Yellow Flag (Needs Improvement)'],
        datasets: [{
            label: 'Number of Students',
            data: [<?php echo count($red_flag); ?>, <?php echo count($yellow_flag); ?>],
            backgroundColor: [
                'rgba(255, 0, 0, 0.7)', // Red
                'rgba(255, 206, 86, 0.7)' // Yellow
            ],
            borderColor: [
                'rgba(255, 0, 0, 1)',
                'rgba(255, 206, 86, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Correlation Between Failing Grades and Attendance'
            },
            tooltip: {
                callbacks: {
                    afterBody: function(context) {
                        if (context[0].label.includes("Red")) {
                            return "Students: <?php echo implode(', ', $red_flag); ?>";
                        } else {
                            return "Students: <?php echo implode(', ', $yellow_flag); ?>";
                        }
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>

   </div>
      <?php include "Includes/footer.php"; ?>
    </div>
  </div>

  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>
  <script>
    $(document).ready(function () {
      $('#dataTableHover').DataTable();
    });
  </script>
</body>
</html>