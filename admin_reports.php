<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reports</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- For Chart.js integration -->
</head>
<body>
    <div class="container mt-5">
        <h2>Reports</h2>
        <p>Generate and view various reports here.</p>
        
        <!-- Report Type Selection -->
        <div class="mb-4">
            <h4>Select Report Type</h4>
            <form method="POST" action="generate_report.php" class="form-inline">
                <div class="form-group mb-2">
                    <label for="reportType" class="sr-only">Report Type</label>
                    <select name="reportType" id="reportType" class="form-control">
                        <option value="sales">Sales Report</option>
                        <option value="customer_activity">Customer Activity</option>
                        <option value="feedback">Customer Feedback</option>
                    </select>
                </div>

                <!-- Date Range Selector -->
                <div class="form-group mx-sm-3 mb-2">
                    <label for="startDate" class="sr-only">Start Date</label>
                    <input type="date" class="form-control" name="startDate" required>
                </div>
                <div class="form-group mb-2">
                    <label for="endDate" class="sr-only">End Date</label>
                    <input type="date" class="form-control" name="endDate" required>
                </div>

                <button type="submit" class="btn btn-primary mb-2">Generate Report</button>
            </form>
        </div>

        <!-- Report Display -->
        <div id="reportResults" class="mt-4">
            <h4>Report Results</h4>
            <?php
            if (isset($_SESSION['report_results'])) {
                echo $_SESSION['report_results'];
                unset($_SESSION['report_results']); // Clear after displaying
            } else {
                echo "<p>No report generated yet.</p>";
            }
            ?>

            <!-- Chart Display -->
            <div class="chart-placeholder mt-4" style="height: 300px;">
                <canvas id="reportChart"></canvas>
            </div>
        </div>

        <!-- Export Options -->
        <div class="mt-4">
            <h4>Export Report</h4>
            <button class="btn btn-success" onclick="window.location.href='export_pdf.php'">Export as PDF</button>
            <button class="btn btn-info" onclick="window.location.href='export_csv.php'">Export as CSV</button>
        </div>

        <!-- Navigation -->
        <div class="container mt-3">
            <a href="admin_dashboard.php" class="btn btn-primary mb-4">Back to Dashboard</a>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('reportChart').getContext('2d');

        // Example chart data (you can replace with PHP-generated data)
        const data = {
            labels: ['January', 'February', 'March', 'April', 'May'], // Replace with dynamic labels
            datasets: [{
                label: 'Sales',
                data: [10, 20, 30, 40, 50], // Replace with dynamic data
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        };

        const reportChart = new Chart(ctx, {
            type: 'line', // or 'bar', 'pie', etc.
            data: data,
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
    </script>
</body>
</html>
