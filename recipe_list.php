<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connection.php';

$sql = "SELECT id, title, description, image_path, ingredients, instructions FROM recipes";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe List - Food Recipe System</title>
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
        <div style="text-align: center; margin-bottom: 40px;">
            <h2 style="color: #ff6b35; font-size: 2.5em; margin-bottom: 10px;">🍽️ Delicious Recipes</h2>
            <p style="font-size: 1.2em; color: #666;">Discover and explore amazing recipes from our collection</p>
        </div>

        <!-- Search Bar -->
        <div style="max-width: 600px; margin: 0 auto 40px auto;">
            <div style="position: relative;">
                <input type="text" id="searchInput" placeholder="🔍 Search recipes by name..." onkeyup="searchRecipes()" style="width: 100%; padding: 15px 20px; font-size: 1.1em; border: 2px solid #ddd; border-radius: 50px; outline: none; transition: all 0.3s ease; box-sizing: border-box;">
                <div id="searchIcon" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); color: #ff6b35; font-size: 1.2em;">🔍</div>
            </div>
        </div>

        <div id="recipeContainer" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px; margin-bottom: 50px;">
            <?php if ($result->num_rows > 0) { ?>
                <?php while($row = $result->fetch_assoc()) { ?>
                    <div class="recipe-card" data-title="<?php echo strtolower($row["title"]); ?>" style="background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.3s ease; animation: fadeInUp 0.6s ease-out;">
                        <?php if ($row["image_path"]) { ?>
                            <div style="height: 200px; overflow: hidden;">
                                <img src="<?php echo $row["image_path"]; ?>" alt="<?php echo $row["title"]; ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                            </div>
                        <?php } else { ?>
                            <div style="height: 200px; background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 4em;">🍽️</div>
                        <?php } ?>
                        <div style="padding: 25px; display: flex; flex-direction: column; height: 100%;">
                            <h3 style="color: #ff6b35; margin-bottom: 10px; font-size: 1.4em;"><?php echo $row["title"]; ?></h3>
                            <p style="color: #666; line-height: 1.6; margin-bottom: 20px; flex-grow: 1;"><?php echo substr($row["description"], 0, 100) . (strlen($row["description"]) > 100 ? '...' : ''); ?></p>
                            <div style="margin-top: auto; padding-top: 15px; border-top: 1px solid rgba(0,0,0,0.1); display: flex; gap: 10px;">
                                <button onclick="showRecipeModal(<?php echo htmlspecialchars(json_encode($row)); ?>)" class="btn" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); flex: 1; padding: 12px 15px; border-radius: 12px; color: white; text-decoration: none; font-weight: 600; font-size: 0.95em; transition: all 0.3s ease; box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4); border: 2px solid rgba(255,255,255,0.2); cursor: pointer;">👁️ Quick View</button>
                                <a href="recipe_detail.php?id=<?php echo $row['id']; ?>" class="btn" style="background: linear-gradient(135deg, #ff6b35 0%, #ff8c42 100%); flex: 1; padding: 12px 15px; border-radius: 12px; color: white; text-decoration: none; font-weight: 600; font-size: 0.95em; transition: all 0.3s ease; box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4); border: 2px solid rgba(255,255,255,0.2); text-align: center; display: flex; align-items: center; justify-content: center;">📖 Details</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div style="grid-column: span 3; text-align: center; padding: 60px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div style="font-size: 4em; margin-bottom: 20px;">🍽️</div>
                    <h3 style="color: #ff6b35; margin-bottom: 10px;">No Recipes Found</h3>
                    <p style="color: #666; font-size: 1.1em;">Try adjusting your search or check back later for new recipes!</p>
                </div>
            <?php } ?>
        </div>

        <div style="text-align: center; margin-top: 50px; padding: 30px; background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(10px);">
            <h3 style="color: #ff6b35; margin-bottom: 15px;">💡 Recipe Tips</h3>
            <p style="font-size: 1.1em; color: #666; max-width: 600px; margin: 0 auto; line-height: 1.6;">
                Looking for inspiration? Try searching for ingredients you have at home or explore recipes by cuisine type!
            </p>
        </div>
    </main>

    <!-- Modal Popup -->
    <div id="recipeModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: 25px; width: 90%; max-width: 800px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideUp 0.3s ease;">
            <div style="position: sticky; top: 0; background: linear-gradient(135deg, #ff6b35 0%, #ff8c42 100%); padding: 20px; border-radius: 25px 25px 0 0; display: flex; justify-content: space-between; align-items: center; z-index: 10;">
                <h2 id="modalTitle" style="color: white; margin: 0; font-size: 1.8em;"></h2>
                <button onclick="closeRecipeModal()" style="background: white; border: none; font-size: 1.5em; cursor: pointer; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">✕</button>
            </div>

            <div style="padding: 40px;">
                <!-- Recipe Image -->
                <div id="modalImage" style="width: 100%; height: 300px; margin-bottom: 30px; border-radius: 15px; overflow: hidden; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                    <img id="recipeImageDisplay" style="width: 100%; height: 100%; object-fit: cover;" alt="Recipe image">
                </div>

                <!-- Description -->
                <div style="margin-bottom: 30px; padding: 20px; background: rgba(255, 107, 53, 0.1); border-radius: 15px; border-left: 5px solid #ff6b35;">
                    <h3 style="color: #ff6b35; margin-top: 0;">📝 Description</h3>
                    <p id="modalDescription" style="color: #666; line-height: 1.6; margin: 0;"></p>
                </div>

                <!-- Ingredients Section -->
                <div style="margin-bottom: 30px; padding: 20px; background: rgba(255, 192, 61, 0.1); border-radius: 15px; border-left: 5px solid #ffc03d;">
                    <h3 style="color: #ff8c42; margin-top: 0; display: flex; align-items: center;"><span style="font-size: 1.5em; margin-right: 10px;">🥕</span>Ingredients</h3>
                    <div id="modalIngredients" style="color: #666; line-height: 1.8; font-family: 'Courier New', monospace; white-space: pre-line;"></div>
                </div>

                <!-- Instructions Section -->
                <div style="margin-bottom: 30px; padding: 20px; background: rgba(76, 175, 80, 0.1); border-radius: 15px; border-left: 5px solid #4CAF50;">
                    <h3 style="color: #4CAF50; margin-top: 0; display: flex; align-items: center;"><span style="font-size: 1.5em; margin-right: 10px;">👨‍🍳</span>Instructions</h3>
                    <div id="modalInstructions" style="color: #666; line-height: 1.8; white-space: pre-line;"></div>
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <a id="detailsLink" href="" class="btn" style="flex: 1; background: linear-gradient(135deg, #ff6b35 0%, #ff8c42 100%); padding: 15px; border-radius: 12px; color: white; text-decoration: none; font-weight: 600; text-align: center; transition: all 0.3s ease; box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4); border: 2px solid rgba(255,255,255,0.2);">📖 View Full Page</a>
                    <button onclick="closeRecipeModal()" style="flex: 1; background: #e0e0e0; padding: 15px; border-radius: 12px; color: #333; font-weight: 600; text-align: center; transition: all 0.3s ease; border: 2px solid #ccc; cursor: pointer; font-size: 1em;">Close</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <footer>
        <p>&copy; 2023 Food Recipe System</p>
    </footer>
    <script>
        function showRecipeModal(recipe) {
            document.getElementById('modalTitle').textContent = recipe.title;
            document.getElementById('modalDescription').textContent = recipe.description;
            document.getElementById('modalIngredients').textContent = recipe.ingredients;
            document.getElementById('modalInstructions').textContent = recipe.instructions;
            document.getElementById('detailsLink').href = 'recipe_detail.php?id=' + recipe.id;
            
            if (recipe.image_path) {
                document.getElementById('recipeImageDisplay').src = recipe.image_path;
            } else {
                document.getElementById('modalImage').innerHTML = '<div style="font-size: 4em;">🍽️</div>';
            }
            
            document.getElementById('recipeModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeRecipeModal() {
            document.getElementById('recipeModal').style.display = 'flex';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        document.getElementById('recipeModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRecipeModal();
            }
        });

        // Close with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeRecipeModal();
            }
        });
    </script>
    <script src="script.js"></script>
</body>
</html>
