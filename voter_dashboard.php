<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "voter") {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM candidates";
$candidates = mysqli_query($conn, $sql);

$vote_check = mysqli_query($conn, "SELECT * FROM votes WHERE user_id = $user_id");
$voted = mysqli_num_rows($vote_check) > 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voter Dashboard - College Voting System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>🗳️ Voter Dashboard</h1>
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</h2>
        
        <div class="nav-links">
            <a href="logout.php">Logout</a>
        </div>

        <?php if ($voted): ?>
            <div class="voted-status">
                ✅ Thank you! Your vote has been successfully recorded.
            </div>
            <div class="message info">
                You have already participated in this election. Thank you for your participation!
            </div>
        <?php else: ?>
            <form method="post" action="vote.php">
                <h3>🏆 Select a candidate to vote for:</h3>
                
                <?php if (mysqli_num_rows($candidates) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($candidates)): ?>
                        <div class="radio-group">
                            <input type="radio" 
                                   id="candidate_<?php echo $row['id']; ?>" 
                                   name="candidate_id" 
                                   value="<?php echo $row['id']; ?>" 
                                   required>
                            <label for="candidate_<?php echo $row['id']; ?>">
                                <?php echo htmlspecialchars($row['name']); ?>
                            </label>
                        </div>
                    <?php endwhile; ?>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <button type="submit">Cast My Vote</button>
                    </div>
                <?php else: ?>
                    <div class="message info">
                        No candidates available for voting at this time.
                    </div>
                <?php endif; ?>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>