<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connection.php';

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Food Recipe System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Food Recipe System</h1>
    </header>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="recipe_list.php">View Recipes</a>
        <?php if ($user_role == 'admin') { ?>
            <a href="admin_users.php">Manage Users</a>
            <a href="admin_recipes.php">Manage Recipes</a>
        <?php } ?>
        <a href="logout.php" onclick="return confirmLogout()">Logout</a>
    </nav>
    <main class="container">
        <div style="text-align: center; margin-bottom: 40px;">
            <h2 style="color: #ff6b35; font-size: 2.5em; margin-bottom: 10px;">Welcome back, <?php echo $_SESSION['username']; ?>! 🎉</h2>
            <p style="font-size: 1.2em; color: #666;">Role: <span style="background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%); color: white; padding: 5px 15px; border-radius: 20px; font-weight: 500;"><?php echo ucfirst($user_role); ?></span></p>
        </div>

        <div class="dashboard-options">
            <div class="option-card" style="animation: fadeInUp 0.6s ease-out;">
                <div style="font-size: 3em; margin-bottom: 15px;">🍽️</div>
                <h3>Explore Recipes</h3>
                <p>Discover delicious recipes from around the world</p>
                <a href="recipe_list.php" class="btn">View Recipes</a>
            </div>

            <?php if ($user_role == 'admin') { ?>
                <div class="option-card" style="animation: fadeInUp 0.8s ease-out;">
                    <div style="font-size: 3em; margin-bottom: 15px;">👥</div>
                    <h3>Admin Panel</h3>
                    <p>Manage users and system settings</p>
                    <a href="admin_users.php" class="btn" style="background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%); color: white;">Manage Users</a>
                </div>
            <?php } ?>

            <div class="option-card" style="animation: fadeInUp 1.2s ease-out;">
                <div style="font-size: 3em; margin-bottom: 15px;">🚪</div>
                <h3>Logout</h3>
                <p>Securely logout from your account</p>
                <a href="logout.php" onclick="return confirmLogout()" class="btn btn-danger">Logout</a>
            </div>
            </div>
            
        <div style="text-align: center; margin-top: 50px; padding: 30px; background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(10px);">
            <h3 style="color: #ff6b35; margin-bottom: 15px;">💡 Did you know?</h3>
            <p style="font-size: 1.1em; color: #666; max-width: 600px; margin: 0 auto; line-height: 1.6;">
                Our recipe collection features authentic dishes from various cuisines. Try searching for your favorite ingredients to discover new meals!
            </p>
        </div>
    </main>
    <footer>
        <p>&copy; 2023 Food Recipe System</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>
