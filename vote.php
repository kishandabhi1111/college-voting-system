<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST["candidate_id"])) {
    header("Location: voter_dashboard.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$candidate_id = intval($_POST["candidate_id"]);

// Prevent double voting
$check_vote = "SELECT * FROM votes WHERE user_id = $user_id";
$vote_result = mysqli_query($conn, $check_vote);

if (mysqli_num_rows($vote_result) > 0) {
    // Redirect with error message
    header("Location: voter_dashboard.php?error=already_voted");
    exit;
}

// Verify candidate exists
$candidate_check = "SELECT * FROM candidates WHERE id = $candidate_id";
$candidate_result = mysqli_query($conn, $candidate_check);

if (mysqli_num_rows($candidate_result) == 0) {
    // Redirect with error message
    header("Location: voter_dashboard.php?error=invalid_candidate");
    exit;
}

// Insert vote
$sql = "INSERT INTO votes (user_id, candidate_id) VALUES ($user_id, $candidate_id)";
if (mysqli_query($conn, $sql)) {
    header("Location: voter_dashboard.php?success=voted");
    exit;
} else {
    header("Location: voter_dashboard.php?error=vote_failed");
    exit;
}
?>