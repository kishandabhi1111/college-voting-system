<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

// Get results
$result = mysqli_query($conn, "SELECT candidates.name, COUNT(votes.id) AS vote_count 
                               FROM candidates 
                               LEFT JOIN votes ON candidates.id = votes.candidate_id 
                               GROUP BY candidates.id 
                               ORDER BY vote_count DESC");

// Get total votes count
$total_votes_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM votes");
$total_votes = mysqli_fetch_assoc($total_votes_query)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - College Voting System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="admin-header">
            <h1>👨‍💼 Admin Dashboard</h1>
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</h2>
        </div>
        
        <div class="nav-links">
            <a href="logout.php">Logout</a>
        </div>

        <div class="message info">
            <strong>Total Votes Cast: <?php echo $total_votes; ?></strong>
        </div>

        <h3>📊 Election Results:</h3>
        
        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>🏆 Rank</th>
                        <th>👤 Candidate Name</th>
                        <th>🗳️ Vote Count</th>
                        <th>📈 Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $rank = 1;
                    while ($row = mysqli_fetch_assoc($result)): 
                        $percentage = $total_votes > 0 ? round(($row['vote_count'] / $total_votes) * 100, 1) : 0;
                    ?>
                        <tr>
                            <td><?php echo $rank; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo $row['vote_count']; ?></td>
                            <td><?php echo $percentage; ?>%</td>
                        </tr>
                    <?php 
                    $rank++;
                    endwhile; 
                    ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="message info">
                No candidates found. Add candidates to start the election.
            </div>
        <?php endif; ?>

        <div class="admin-actions">
            <a href="add_candidate.php" class="btn">➕ Add New Candidate</a>
        </div>
    </div>
</body>
</html>