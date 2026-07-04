<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: ../login.html");
    exit();
}

require_once "db.php";

$stmt = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | ZKRCompany</title>
    <link rel="icon" type="image/jpeg" href="../public/zkr.jpg">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="nav">
    <a href="../index.html" class="logo">
        <img src="../public/zkr.jpg" alt="ZKRCompany" class="logo-img">
        Admin Dashboard
    </a>
    <nav>
        <a href="../index.html">View Website</a>
        <a href="logout.php" style="color: #ef4444;">Logout</a>
    </nav>
</header>

<main class="container admin-header">
    <h2 class="section-title">Contact Messages</h2>
    
    <div class="cards">
        <?php if (count($messages) > 0): ?>
            <?php foreach ($messages as $message): ?>
                <div class="card admin-message">
                    <h3><?= htmlspecialchars($message["name"]) ?></h3>
                    <p><strong>Email:</strong> <?= htmlspecialchars($message["email"]) ?></p>
                    <p><strong>Subject:</strong> <?= htmlspecialchars($message["subject"]) ?></p>
                    <p><?= nl2br(htmlspecialchars($message["message"])) ?></p>
                    <small>Received: <?= htmlspecialchars($message["created_at"]) ?></small>
                    <br><br>
                    <a href="delete.php?id=<?= $message["id"] ?>" class="btn" style="background: #ef4444; box-shadow: none;" onclick="return confirm('Are you sure you want to delete this message?')">Delete</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card" style="text-align: center; grid-column: 1 / -1;">
                <p>No messages found.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<script src="../assets/js/main.js"></script>
</body>
</html>