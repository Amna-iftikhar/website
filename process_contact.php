<?php
include('includes/db_config.php');

if (isset($_POST['send_msg'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$msg')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Success! Your message has been sent to the HopeStream Team.');
                window.location.href='contact.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>