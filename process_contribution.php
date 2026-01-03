<?php
// Database connection ko include karein
include('includes/db_config.php');

if (isset($_POST['submit_donation'])) {
    
    // Form se data lena aur sanitize karna (Security)
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email_address']);
    $type = mysqli_real_escape_string($conn, $_POST['contribution_type']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);

    // Database mein data insert karne ki query
    $sql = "INSERT INTO user_contributions (fullname, email_address, contribution_type, amount) 
            VALUES ('$fullname', '$email', '$type', '$amount')";

    // Query run karna aur check karna
    if (mysqli_query($conn, $sql)) {
        // Success Message (Aapne kaha tha instructions English mein hon)
        echo "<script>
                alert('Success! Your contribution has been recorded successfully.');
                window.location.href='index.php';
              </script>";
    } else {
        // Error Message
        echo "System Error: Unable to process request. " . mysqli_error($conn);
    }

    // Connection close karna
    mysqli_close($conn);
} else {
    // Agar koi direct is page par aaye to wapis bhej dena
    header("Location: contribute.php");
    exit();
}
?>