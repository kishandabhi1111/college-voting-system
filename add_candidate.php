<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    
    if (!empty($name)) {
        // Check if candidate already exists
        $check_sql = "SELECT * FROM candidates WHERE name = '" . mysqli_real_escape_string($conn, $name) . "'";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = "Candidate with this name already exists!";
        } else {
            $sql = "INSERT INTO candidates (name) VALUES ('" . mysqli_real_escape_string($conn, $name) . "')";
            if (mysqli_query($conn, $sql)) {
                $success = "Candidate added successfully!";
                $name = ""; // Clear the input
            } else {
                $error = "Failed to add candidate. Please try again.";
            }
        }
    } else {
        $error = "Please enter a candidate name.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Candidate - College Voting System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="admin-header">
            <h1>➕ Add New Candidate</h1>
        </div>
        
        <div class="nav-links">
            <a href="admin_dashboard.php">🔙 Back to Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>

        <?php if (!empty($success)): ?>
            <div class="message success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($error)): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="name">👤 Candidate Name:</label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" 
                       placeholder="Enter candidate's full name"
                       required>
            </div>
            
            <div class="form-group" style="text-align: center;">
                <button type="submit">✅ Add Candidate</button>
            </div>
        </form>

        <div class="message info">
            <strong>Note:</strong> Make sure to double-check the candidate's name before adding. 
            Duplicate names are not allowed.
        </div>
    </div>
</body>
</html>