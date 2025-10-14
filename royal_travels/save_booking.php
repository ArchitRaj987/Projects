<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// Debugging: Print the POST data to check the form values
error_log(print_r($_POST, true));

// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "travel_booking";  // Ensure your database name is correct

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Form handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $destination = isset($_POST['destination']) ? $_POST['destination'] : null;  // Fetch 'destination'
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $adults = $_POST['adults'];
    $children = isset($_POST['child']) ? $_POST['child'] : 0;  // Default children to 0 if not provided
    $total_price = isset($_POST['price']) ? $_POST['price'] : 0;  // Fetch 'price' from hidden input

    // Check if destination and price are not empty
    if (empty($destination) || empty($total_price)) {
        echo "Error: Missing destination or price.";
        exit;
    }

    // Prepare the SQL query with placeholders
    $sql = "INSERT INTO bookings (destination, name, email, mobile, adults, children, total_price)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    // Prepare statement
    $stmt = $conn->prepare($sql);

    // Bind parameters to the SQL query
    $stmt->bind_param("ssssiii", $destination, $name, $email, $mobile, $adults, $children, $total_price);

    // Execute the statement
    if ($stmt->execute()) {
        // Redirect to thank you page
        header("Location: thankyou.html");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
}

$conn->close();
?>
