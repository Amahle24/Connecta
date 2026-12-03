<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Connecta - Reports</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            margin: 0;
        }

        /* Sidebar */

        /* Main Content */
        .main-content {
            margin-left: 240px;
            padding: 15px 25px;
            flex: 1;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .top-bar input {
            width: 200px;
            padding: 6px 10px;
            border-radius: 15px;
            border: 1px solid #ccc;
            font-size: 13px;
        }

        .icons span {
            margin-left: 10px;
            font-size: 18px;
            cursor: pointer;
        }

        /* Dashboard Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 12px 15px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            margin: 0;
            font-size: 14px;
            color: #333;
        }

        .card p {
            font-size: 18px;
            margin: 6px 0;
            font-weight: bold;
        }

        .card small {
            font-size: 11px;
            color: gray;
        }

        /* Chart */
        .chart-container {
            background: white;
            border-radius: 10px;
            margin-top: 20px;
            padding: 15px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
        }

        /* Tables */
        .tables {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        table th,
        table td {
            border-bottom: 1px solid #eee;
            padding: 8px;
            text-align: left;
        }

        table th {
            background: #40739e;
            color: white;
            font-size: 13px;
        }

        table tr:hover {
            background: #f1f2f6;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>Connecta</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="student_section.php">Student Section</a>
        <a href="instructor_section.php">Instructor Section</a>
        <a href="classes.php">Courses</a>
        <a href="admin_invoices.php">Payment Invoice</a>
        <a href="report.php" class="active">Reports</a>
         <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>

    <div class="main-content">

    
        <!-- Chart -->
        <div class="chart-container">
            <h3>Student Progress Overview</h3>
            <canvas id="progressChart"></canvas>
        </div>

        <!-- Tables -->
        <div class="tables">
            <div>
                <h3>Instructorf . List</h3>
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                    </tr>
                    <tr>
                        <td>J Sam</td>
                        <td>Available</td>
                    </tr>
                    <tr>
                        <td>D Nonxaleko</td>
                        <td>Not Available</td>
                    </tr>
                    <tr>
                        <td>S dan</td>
                        <td>Available</td>
                    </tr>
                </table>
            </div>

            <div>
                <h3>Student List</h3>
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Email address</th>
                        <th>Date</th>
                        <th>Progress</th>
                    </tr>
                    <tr>
                        <td>Khanyisa Mbali</td>
                        <td>khanyisambali@gmail.com</td>
                        <td>1 October 2025</td>
                        <td>85%</td>
                    </tr>
                    <tr>
                        <td>Sive Lokwana</td>
                        <td>sivelokwana@gmail.com</td>
                        <td>18 Jul 2025</td>
                        <td>75%</td>
                    </tr>
                    <tr>
                        <td>Gosego mabihi</td>
                        <td>202343101@spu.ac.za</td>
                        <td>1 October 2025</td>
                        <td>90%</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('progressChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Web Development', 'Graphic Design', 'Computer literacy', 'photography', 'Programming', 'Statistics'],
                datasets: [{
                    label: 'Average Progress (%)',
                    data: [80, 70, 85, 60, 90, 75],
                    backgroundColor: '#40739e'
                }]
            },
            options: {
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { display: false } }
            }
        });
    </script>
</body>

</html>