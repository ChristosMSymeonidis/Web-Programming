<?php
require 'connection.php'; // Include the database connection file

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the POST data from the form
    $sam = isset($_POST['sam']) ? intval($_POST['sam']) : null;
    $sname = isset($_POST['sname']) ? trim($_POST['sname']) : null;
    $ssurname = isset($_POST['ssurname']) ? trim($_POST['ssurname']) : null;
    $sfather = isset($_POST['sfather']) ? trim($_POST['sfather']) : null;
    $syear = isset($_POST['syear']) ? intval($_POST['syear']) : null;

    // Validate input
    if ($sam && $sname && $ssurname && $sfather && $syear) {
        // Prepare the SQL query to insert data
        $stmt = $conn->prepare("INSERT INTO students_ece (sam, sname, ssurname, sfather, syear) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isssi", $sam, $sname, $ssurname, $sfather, $syear);

        // Execute the query and check if it succeeded
        if ($stmt->execute()) {
            echo "New student added successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Please fill in all the required fields.";
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
                  .link-container {
            margin-top: 20px;
            text-align: center;
        }
        .link-container a {
            text-decoration: none;
            color: #007BFF;
            font-size: 18px;
            font-weight: bold;
        }
        .link-container a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

        <div class="link-container">
        <a href="studList.php">See the Student List</a>
    </div>
</body>
</html>