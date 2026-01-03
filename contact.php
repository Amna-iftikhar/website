<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | HopeStream Support</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .contact-box { background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 50px rgba(0,0,0,0.1); }
        .info-side { background: var(--secondary-color); color: white; padding: 40px; }
        .form-side { padding: 40px; }
        .form-control { border: none; border-bottom: 2px solid #eee; border-radius: 0; padding: 12px 5px; transition: 0.3s; }
        .form-control:focus { box-shadow: none; border-color: var(--primary-color); }
    </style>
</head>
<body class="bg-light">

<?php include('includes/header.php'); ?>

<div class="container my-5 py-5">
    <div class="text-center mb-5">
        <h2 class="section-title">Get In Touch</h2>
        <p class="text-muted">Have questions? We are here to help 24/7.</p>
    </div>

    <div class="row contact-box g-0">
        <div class="col-md-5 info-side d-flex flex-column justify-content-center">
            <h3 class="fw-bold mb-4">Contact Information</h3>
            <p class="opacity-75 mb-5">Fill out the form and our team will get back to you within 24 hours.</p>
            
            <div class="d-flex align-items-center mb-4">
                <div class="me-3 fs-3">📍</div>
                <div><strong>Office:</strong><br>123 Hope Avenue, Faisalabad, PK</div>
            </div>
            <div class="d-flex align-items-center mb-4">
                <div class="me-3 fs-3">📞</div>
                <div><strong>Phone:</strong><br>+92 300 1234567</div>
            </div>
            <div class="d-flex align-items-center">
                <div class="me-3 fs-3">✉️</div>
                <div><strong>Email:</strong><br>support@hopestream.org</div>
            </div>
        </div>

        <div class="col-md-7 form-side">
            <form action="process_contact.php" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="small fw-bold">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="small fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="small fw-bold">Message</label>
                    <textarea name="message" class="form-control" rows="4" placeholder="Write your message here..." required></textarea>
                </div>
                <button type="submit" name="send_msg" class="btn-main w-100">Send Message</button>
            </form>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
</body>
</html>