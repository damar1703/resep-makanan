<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

include 'db_connection.php';

$message = '';
$recipe = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM recipes WHERE id = $id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $recipe = $result->fetch_assoc();
    } else {
        header("Location: admin_recipes.php");
        exit();
    }
} else {
    header("Location: admin_recipes.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $ingredients = $_POST['ingredients'];
    $instructions = $_POST['instructions'];

    $image_path = $recipe['image_path']; // Keep existing image by default

    // Handle new image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "images/";
        $file_extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $allowed_extensions = array("jpg", "jpeg", "png", "gif");

        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = uniqid() . "." . $file_extension;
            $target_file = $target_dir . $new_filename;

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_path = $target_file;
            } else {
                $message = "Error uploading image.";
            }
        } else {
            $message = "Invalid file type. Only JPG, JPEG, PNG & GIF files are allowed.";
        }
    }

    if (empty($message)) {
        $sql = "UPDATE recipes SET title='$title', description='$description', image_path='$image_path', ingredients='$ingredients', instructions='$instructions' WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            $message = "Recipe updated successfully!";
            // Refresh recipe data
            $sql = "SELECT * FROM recipes WHERE id = $id";
            $result = $conn->query($sql);
            $recipe = $result->fetch_assoc();
        } else {
            $message = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Recipe - Food Recipe System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Food Recipe System</h1>
    </header>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="recipe_list.php">View Recipes</a>
        <a href="admin_users.php">Manage Users</a>
        <a href="admin_recipes.php">Manage Recipes</a>
        <a href="logout.php" onclick="return confirmLogout()">Logout</a>
    </nav>
    <main class="container">
        <h2 style="color: #ff6b35; text-align: center; margin-bottom: 30px;">✏️ Edit Recipe</h2>

        <?php if ($message) { ?>
            <div style="background: rgba(76, 175, 80, 0.1); color: #4CAF50; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <div style="background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 30px; border-radius: 15px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); max-width: 800px; margin: 0 auto;">
            <form method="post" action="edit_recipe.php?id=<?php echo $recipe['id']; ?>" enctype="multipart/form-data" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <input type="hidden" name="id" value="<?php echo $recipe['id']; ?>">
                <div>
                    <label for="title" style="display: block; margin-bottom: 5px; font-weight: 500;">Title:</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($recipe['title']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                </div>
                <div>
                    <label for="description" style="display: block; margin-bottom: 5px; font-weight: 500;">Description:</label>
                    <input type="text" id="description" name="description" value="<?php echo htmlspecialchars($recipe['description']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                </div>
                <div style="grid-column: span 2;">
                    <label for="image" style="display: block; margin-bottom: 5px; font-weight: 500;">Recipe Image:</label>
                    <div id="image-upload-area" style="border: 2px dashed #ddd; border-radius: 8px; padding: 20px; text-align: center; background: rgba(255,255,255,0.8); transition: all 0.3s ease; cursor: pointer;">
                        <div id="upload-icon" style="font-size: 48px; color: #ff6b35; margin-bottom: 10px;">📸</div>
                        <p style="margin: 0 0 10px 0; color: #666;">Drag & drop a new image here or click to browse</p>
                        <p style="margin: 0; font-size: 0.9em; color: #999;">Supported formats: JPG, JPEG, PNG, GIF</p>
                        <input type="file" id="image" name="image" accept="image/*" style="display: none;">
                    </div>
                    <div id="image-preview" style="margin-top: 10px; <?php echo $recipe['image_path'] ? 'display: block;' : 'display: none;'; ?>">
                        <img id="preview-img" src="<?php echo $recipe['image_path'] ? $recipe['image_path'] : ''; ?>" alt="Current Image" style="max-width: 200px; max-height: 200px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                        <p style="margin: 5px 0 0 0; font-size: 0.9em; color: #666;">Current image</p>
                    </div>
                </div>
                <div style="grid-column: span 2;">
                    <label for="ingredients" style="display: block; margin-bottom: 5px; font-weight: 500;">Ingredients:</label>
                    <textarea id="ingredients" name="ingredients" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; min-height: 80px;"><?php echo htmlspecialchars($recipe['ingredients']); ?></textarea>
                </div>
                <div style="grid-column: span 2;">
                    <label for="instructions" style="display: block; margin-bottom: 5px; font-weight: 500;">Instructions:</label>
                    <textarea id="instructions" name="instructions" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; min-height: 80px;"><?php echo htmlspecialchars($recipe['instructions']); ?></textarea>
                </div>
                <div style="grid-column: span 2; display: flex; gap: 10px;">
                    <button type="submit" class="btn" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); flex: 1;">Update Recipe</button>
                    <a href="admin_recipes.php" class="btn btn-danger" style="flex: 1; text-align: center; text-decoration: none;">Cancel</a>
                </div>
            </form>
        </div>
    </main>
    <footer>
        <p>&copy; 2023 Food Recipe System</p>
    </footer>
    <script src="script.js"></script>
    <script>
        // Image upload functionality for edit form
        const uploadArea = document.getElementById('image-upload-area');
        const fileInput = document.getElementById('image');
        const preview = document.getElementById('image-preview');
        const previewImg = document.getElementById('preview-img');
        const uploadIcon = document.getElementById('upload-icon');

        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        // Highlight drop area when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });

        // Handle dropped files
        uploadArea.addEventListener('drop', handleDrop, false);

        // Handle click to browse
        uploadArea.addEventListener('click', () => fileInput.click());

        // Handle file selection
        fileInput.addEventListener('change', handleFiles, false);

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        function highlight(e) {
            uploadArea.style.borderColor = '#ff6b35';
            uploadArea.style.backgroundColor = 'rgba(255, 107, 53, 0.1)';
        }

        function unhighlight(e) {
            uploadArea.style.borderColor = '#ddd';
            uploadArea.style.backgroundColor = 'rgba(255,255,255,0.8)';
        }

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles({ target: { files: files } });
        }

        function handleFiles(e) {
            const files = e.target.files;
            if (files.length > 0) {
                const file = files[0];
                if (file.type.startsWith('image/')) {
                    previewFile(file);
                } else {
                    alert('Please select an image file.');
                }
            }
        }

        function previewFile(file) {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onloadend = function() {
                previewImg.src = reader.result;
                preview.style.display = 'block';
                uploadIcon.style.display = 'none';
                uploadArea.querySelector('p').textContent = 'New image selected: ' + file.name;
                // Update the label for current image
                const currentLabel = preview.querySelector('p');
                if (currentLabel) {
                    currentLabel.textContent = 'New image (will replace current)';
                } else {
                    const label = document.createElement('p');
                    label.style.margin = '5px 0 0 0';
                    label.style.fontSize = '0.9em';
                    label.style.color = '#666';
                    label.textContent = 'New image (will replace current)';
                    preview.appendChild(label);
                }
            }
        }
    </script>
</body>
</html>
