<?php include('includes/db_config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make a Contribution | HopeStream</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --main-color: #ff6b00; }
        .btn-primary { background-color: var(--main-color); border: none; }
        .form-container { background: #f9f9f9; padding: 40px; border-radius: 15px; box-shadow: 0px 0px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-light">

<?php include('includes/header.php'); ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 form-container">
            <h2 class="text-center mb-4 fw-bold">Support Our Mission</h2>
            <p class="text-center text-muted">Your small gift can bring a huge change.</p>
            
            <form action="process_contribution.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="fullname" class="form-control" placeholder="Enter your name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email_address" class="form-control" placeholder="name@example.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contribution Type</label>
                    <select name="contribution_type" class="form-select" required>
                        <option value="">Select Category</option>
                        <option value="Food Support">Food Support</option>
                        <option value="Medical Aid">Medical Aid</option>
                        <option value="Education">Education Fund</option>
                        <option value="General">General Donation</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Amount ($)</label>
                    <input type="number" name="amount" class="form-control" placeholder="Enter amount" required>
                </div>

                <button type="submit" name="submit_donation" class="btn btn-primary w-100 py-2 fs-5">Proceed to Secure Donation</button>
            </form>
        </div>
    </div>
</div>
<?php include('includes/footer.php'); ?>
</body>
</html>