<?php include('includes/db_config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contribution Records | HopeStream</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include('includes/header.php'); ?>
    <div class="container mt-5">
        <h2 class="mb-4 fw-bold">Recent Contribution Logs</h2>
        <table class="table table-hover table-bordered bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Donor Name</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM user_contributions ORDER BY id DESC");
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['fullname']}</td>
                            <td>{$row['email_address']}</td>
                            <td>{$row['contribution_type']}</td>
                            <td>\${$row['amount']}</td>
                            <td>{$row['submission_date']}</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
    </div>
    <?php include('includes/footer.php'); ?>
</body>
</html>