<?php
require 'connection.php'; // Include the database connection file

// SQL query to fetch all rows from the students table
$sql = "SELECT * FROM students_ece";
$result = $conn->query($sql);
$wanted_columns = ['sid','sam','sname','ssurname','sfather','syear'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Table</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20px 0;
            font-size: 18px;
            text-align: left;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        table th {
            background-color: #f4f4f4;
        }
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
    <h1>Students List</h1>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <?php
                    // Dynamically fetch and display column headers
                    while ($field = $result->fetch_field()) {
                        if(in_array($field->name,$wanted_columns))
                        echo "<th>" . htmlspecialchars($field->name) . "</th>";
                    }
                    // Reset pointer for row data
                    $result->data_seek(0);
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch and display each row
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    foreach ($row as $key => $value) {
                        if(in_array($key,$wanted_columns))
                        echo "<td>" . htmlspecialchars($value) . "</td>";
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No students found in the database.</p>
    <?php endif; ?>

    <?php $conn->close(); // Close the database connection ?>

    <div class="link-container">
        <a href="studForm.html">Add a New Student</a>
    </div>
</body>
</html>