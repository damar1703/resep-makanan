z<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connection.php';

$recipe = null;
if (isset($_GET['id'])) {
    $recipe_id = $_GET['id'];
    $sql = "SELECT * FROM recipes WHERE id = $recipe_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $recipe = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $recipe ? $recipe["title"] : "Recipe Details"; ?> - Food Recipe System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Food Recipe System</h1>
    </header>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="recipe_list.php">View Recipes</a>
        <?php if ($_SESSION['role'] == 'admin') { ?>
            <a href="admin_users.php">Manage Users</a>
            <a href="admin_recipes.php">Manage Recipes</a>
        <?php } ?>
        <a href="logout.php" onclick="return confirmLogout()">Logout</a>
    </nav>
    <main class="container">
        <?php if ($recipe) { ?>
            <!-- Recipe Hero Section -->
            <div style="position: relative; margin-bottom: 60px; padding: 60px 0; background: linear-gradient(135deg, rgba(255, 107, 53, 0.1) 0%, rgba(255, 140, 66, 0.1) 100%); border-radius: 25px; overflow: hidden;">
                <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('<?php echo $recipe["image_path"] ? $recipe["image_path"] : ""; ?>') center/cover; opacity: 0.1; filter: blur(2px);"></div>
                <div style="position: relative; z-index: 1; text-align: center; color: #333;">
                    <div style="font-size: 4em; margin-bottom: 20px;">🍽️</div>
                    <h1 style="color: #ff6b35; font-size: 3em; margin-bottom: 15px; font-weight: 700;"><?php echo $recipe["title"]; ?></h1>
                    <p style="font-size: 1.3em; color: #666; max-width: 700px; margin: 0 auto; line-height: 1.7; font-style: italic;"><?php echo $recipe["description"]; ?></p>
                </div>
            </div>

            <!-- Recipe Stats -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-bottom: 50px;">
                <div style="text-align: center; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div style="font-size: 2.5em; margin-bottom: 10px;">⏱️</div>
                    <h4 style="color: #ff6b35; margin-bottom: 5px;">Prep Time</h4>
                    <p style="color: #666; font-size: 1.1em;">15-20 mins</p>
                </div>
                <div style="text-align: center; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div style="font-size: 2.5em; margin-bottom: 10px;">👥</div>
                    <h4 style="color: #ff6b35; margin-bottom: 5px;">Servings</h4>
                    <p style="color: #666; font-size: 1.1em;">4 people</p>
                </div>
                <div style="text-align: center; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div style="font-size: 2.5em; margin-bottom: 10px;">🔥</div>
                    <h4 style="color: #ff6b35; margin-bottom: 5px;">Difficulty</h4>
                    <p style="color: #666; font-size: 1.1em;">Easy</p>
                </div>
            </div>

            <!-- Recipe Content -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; margin-bottom: 60px;">

                <!-- Ingredients Section -->
                <div style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%); backdrop-filter: blur(15px); padding: 40px; border-radius: 25px; box-shadow: 0 15px 40px rgba(0,0,0,0.1); border: 1px solid rgba(255,255,255,0.2);">
                    <div style="display: flex; align-items: center; margin-bottom: 30px;">
                        <div style="background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5em; margin-right: 20px;">🥕</div>
                        <h2 style="color: #ff6b35; margin: 0; font-size: 2em; font-weight: 600;">Ingredients</h2>
                    </div>
                    <div style="background: rgba(255,255,255,0.9); padding: 25px; border-radius: 20px; border-left: 5px solid #ff6b35; box-shadow: inset 0 2px 10px rgba(0,0,0,0.05);">
                        <div style="font-family: 'Courier New', monospace; font-size: 1.1em; line-height: 2; color: #333; white-space: pre-line;"><?php echo $recipe["ingredients"]; ?></div>
                    </div>
                </div>

                <!-- Instructions Section -->
                <div style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%); backdrop-filter: blur(15px); padding: 40px; border-radius: 25px; box-shadow: 0 15px 40px rgba(0,0,0,0.1); border: 1px solid rgba(255,255,255,0.2);">
                    <div style="display: flex; align-items: center; margin-bottom: 30px;">
                        <div style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5em; margin-right: 20px;">👨‍🍳</div>
                        <h2 style="color: #4CAF50; margin: 0; font-size: 2em; font-weight: 600;">Instructions</h2>
                    </div>
                    <div style="background: rgba(255,255,255,0.9); padding: 25px; border-radius: 20px; border-left: 5px solid #4CAF50; box-shadow: inset 0 2px 10px rgba(0,0,0,0.05);">
                        <div style="font-size: 1.1em; line-height: 2; color: #333; white-space: pre-line;"><?php echo $recipe["instructions"]; ?></div>
                    </div>
                </div>
            </div>

            <!-- Recipe Image Gallery -->
            <?php if ($recipe["image_path"]) { ?>
                <div style="text-align: center; margin-bottom: 60px;">
                    <div style="max-width: 800px; margin: 0 auto; border-radius: 25px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.15);">
                        <img src="<?php echo $recipe["image_path"]; ?>" alt="<?php echo $recipe["title"]; ?>" style="width: 100%; height: auto; display: block; transition: transform 0.3s ease;">
                    </div>
                    <p style="margin-top: 15px; color: #666; font-style: italic;">Beautiful presentation of <?php echo $recipe["title"]; ?></p>
                </div>
            <?php } ?>

            <!-- Action Buttons -->
            <div style="display: flex; justify-content: center; gap: 20px; margin-top: 60px; flex-wrap: wrap;">
                <a href="recipe_list.php" class="btn" style="background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%); color: white; padding: 15px 30px; border-radius: 50px; display: inline-flex; align-items: center; gap: 10px; font-size: 1.1em; font-weight: 500; box-shadow: 0 8px 25px rgba(33, 150, 243, 0.3);">
                    ← Back to Recipes
                </a>
                <?php if ($_SESSION['role'] == 'admin') { ?>
                    <a href="admin_recipes.php" class="btn" style="background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%); color: white; padding: 15px 30px; border-radius: 50px; display: inline-flex; align-items: center; gap: 10px; font-size: 1.1em; font-weight: 500;">
                    ⚙️ Manage Recipes
                </a>
                <?php } ?>
            </div>

        <?php } else { ?>
            <!-- Recipe Not Found -->
            <div style="text-align: center; padding: 100px 40px; background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.9) 100%); backdrop-filter: blur(15px); border-radius: 30px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); margin: 60px 0;">
                <div style="font-size: 5em; margin-bottom: 30px; opacity: 0.7;">🍽️</div>
                <h1 style="color: #ff6b35; margin-bottom: 20px; font-size: 3em; font-weight: 700;">Recipe Not Found</h1>
                <p style="color: #666; font-size: 1.3em; margin-bottom: 40px; max-width: 500px; margin-left: auto; margin-right: auto; line-height: 1.6;">The recipe you're looking for doesn't exist or may have been removed from our collection.</p>
                <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
                    <a href="recipe_list.php" class="btn" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); color: white; padding: 18px 35px; border-radius: 50px; display: inline-flex; align-items: center; gap: 10px; font-size: 1.2em; font-weight: 500; box-shadow: 0 10px 30px rgba(76, 175, 80, 0.3);">
                        ← Back to Recipes
                    </a>
                    <a href="index.php" class="btn" style="background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%); color: white; padding: 18px 35px; border-radius: 50px; display: inline-flex; align-items: center; gap: 10px; font-size: 1.2em; font-weight: 500;">
                        🏠 Go to Dashboard
                    </a>
                </div>
            </div>
        <?php } ?>
    </main>
    <footer>
        <p>&copy; 2023 Food Recipe System</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>
