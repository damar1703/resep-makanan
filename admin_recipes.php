<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

include 'db_connection.php';

// Handle recipe actions
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_recipe'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $ingredients = $_POST['ingredients'];
        $instructions = $_POST['instructions'];

        $image_path = '';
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
            $sql = "INSERT INTO recipes (title, description, image_path, ingredients, instructions) VALUES ('$title', '$description', '$image_path', '$ingredients', '$instructions')";
            if ($conn->query($sql) === TRUE) {
                $message = "Recipe added successfully!";
            } else {
                $message = "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    } elseif (isset($_POST['edit_recipe'])) {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $image_path = $_POST['image_path'];
        $ingredients = $_POST['ingredients'];
        $instructions = $_POST['instructions'];

        $sql = "UPDATE recipes SET title='$title', description='$description', image_path='$image_path', ingredients='$ingredients', instructions='$instructions' WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            $message = "Recipe updated successfully!";
        } else {
            $message = "Error: " . $sql . "<br>" . $conn->error;
        }
    } elseif (isset($_POST['delete_recipe'])) {
        $id = $_POST['delete_id'];

        $sql = "DELETE FROM recipes WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            $message = "Recipe deleted successfully!";
        } else {
            $message = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

$sql = "SELECT id, title, description, image_path FROM recipes";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Recipe Management - Food Recipe System</title>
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
        <h2 style="color: #ff6b35; text-align: center; margin-bottom: 30px;">🍽️ Recipe Management Dashboard</h2>

        <?php if ($message) { ?>
            <div style="background: rgba(76, 175, 80, 0.1); color: #4CAF50; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <!-- Add Recipe Form -->
        <div style="background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 30px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
            <h3 style="color: #ff6b35; margin-bottom: 20px;">➕ Add New Recipe</h3>
            <form method="post" action="admin_recipes.php" enctype="multipart/form-data" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div>
                    <label for="title" style="display: block; margin-bottom: 5px; font-weight: 500;">Title:</label>
                    <input type="text" id="title" name="title" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                </div>
                <div>
                    <label for="description" style="display: block; margin-bottom: 5px; font-weight: 500;">Description:</label>
                    <input type="text" id="description" name="description" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                </div>
                <div style="grid-column: span 2;">
                    <label for="image" style="display: block; margin-bottom: 5px; font-weight: 500;">Recipe Image:</label>
                    <div id="image-upload-area" style="border: 2px dashed #ddd; border-radius: 8px; padding: 20px; text-align: center; background: rgba(255,255,255,0.8); transition: all 0.3s ease; cursor: pointer;">
                        <div id="upload-icon" style="font-size: 48px; color: #ff6b35; margin-bottom: 10px;">📸</div>
                        <p style="margin: 0 0 10px 0; color: #666;">Drag & drop an image here or click to browse</p>
                        <p style="margin: 0; font-size: 0.9em; color: #999;">Supported formats: JPG, JPEG, PNG, GIF</p>
                        <input type="file" id="image" name="image" accept="image/*" style="display: none;">
                    </div>
                    <div id="image-preview" style="margin-top: 10px; display: none;">
                        <img id="preview-img" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    </div>
                </div>
                <div style="grid-column: span 2;">
                    <label for="ingredients" style="display: block; margin-bottom: 5px; font-weight: 500;">Ingredients:</label>
                    <textarea id="ingredients" name="ingredients" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; min-height: 80px;"></textarea>
                </div>
                <div style="grid-column: span 2;">
                    <label for="instructions" style="display: block; margin-bottom: 5px; font-weight: 500;">Instructions:</label>
                    <textarea id="instructions" name="instructions" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; min-height: 80px;"></textarea>
                </div>
                <div style="display: flex; align-items: end;">
                    <button type="submit" name="add_recipe" class="btn" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); width: 100%;">Add Recipe</button>
                </div>
            </form>
        </div>

        <!-- Recipe List -->
        <div style="background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 30px; border-radius: 15px; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
            <h3 style="color: #ff6b35; margin-bottom: 20px;">📋 Recipe List</h3>
            <?php if ($result->num_rows > 0) { ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; margin: 20px 0; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-radius: 10px; overflow: hidden; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%); color: white;">
                                <th style="padding: 15px; text-align: left; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">ID</th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Title</th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Description</th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Image</th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()) { ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.3s ease;" onmouseover="this.style.background='rgba(255, 107, 53, 0.05)'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 15px;"><?php echo $row["id"]; ?></td>
                                    <td style="padding: 15px;"><?php echo $row["title"]; ?></td>
                                    <td style="padding: 15px;"><?php echo substr($row["description"], 0, 50) . (strlen($row["description"]) > 50 ? '...' : ''); ?></td>
                                    <td style="padding: 15px;">
                                        <?php if ($row["image_path"]) { ?>
                                            <img src="<?php echo $row["image_path"]; ?>" alt="Image" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                        <?php } else { ?>
                                            No Image
                                        <?php } ?>
                                    </td>
                                    <td style="padding: 15px;">
                                        <button onclick="editRecipe(<?php echo $row['id']; ?>)" class="btn" style="background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%); margin-right: 5px; padding: 5px 10px; font-size: 0.8em;">Edit</button>
                                        <button onclick="deleteRecipe(<?php echo $row['id']; ?>, '<?php echo $row['title']; ?>')" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8em;">Delete</button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <p style="text-align: center; color: #666; font-style: italic;">No recipes found.</p>
            <?php } ?>
        </div>

        <!-- Edit Recipe Modal (Hidden by default) -->
        <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; backdrop-filter: blur(5px);">
            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 15px; box-shadow: 0 8px 32px rgba(0,0,0,0.3); min-width: 600px; max-height: 80vh; overflow-y: auto;">
                <h3 style="color: #ff6b35; margin-bottom: 20px; text-align: center;">✏️ Edit Recipe</h3>
                <form method="post" action="admin_recipes.php" id="editForm">
                    <input type="hidden" id="edit_id" name="id">
                    <div style="margin-bottom: 15px;">
                        <label for="edit_title" style="display: block; margin-bottom: 5px; font-weight: 500;">Title:</label>
                        <input type="text" id="edit_title" name="title" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label for="edit_description" style="display: block; margin-bottom: 5px; font-weight: 500;">Description:</label>
                        <input type="text" id="edit_description" name="description" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label for="edit_image_path" style="display: block; margin-bottom: 5px; font-weight: 500;">Image Path:</label>
                        <input type="text" id="edit_image_path" name="image_path" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label for="edit_ingredients" style="display: block; margin-bottom: 5px; font-weight: 500;">Ingredients:</label>
                        <textarea id="edit_ingredients" name="ingredients" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; min-height: 80px;"></textarea>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label for="edit_instructions" style="display: block; margin-bottom: 5px; font-weight: 500;">Instructions:</label>
                        <textarea id="edit_instructions" name="instructions" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; min-height: 80px;"></textarea>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="edit_recipe" class="btn" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); flex: 1;">Update Recipe</button>
                        <button type="button" onclick="closeEditModal()" class="btn btn-danger" style="flex: 1;">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; backdrop-filter: blur(5px);">
            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 15px; box-shadow: 0 8px 32px rgba(0,0,0,0.3); text-align: center; min-width: 300px;">
                <h3 style="color: #f44336; margin-bottom: 20px;">⚠️ Confirm Delete</h3>
                <p id="deleteMessage" style="margin-bottom: 20px; color: #666;"></p>
                <form method="post" action="admin_recipes.php" id="deleteForm" style="display: inline;">
                    <input type="hidden" id="delete_id" name="delete_id">
                    <button type="submit" name="delete_recipe" class="btn btn-danger" style="margin-right: 10px;">Delete</button>
                    <button type="button" onclick="closeDeleteModal()" class="btn" style="background: linear-gradient(135deg, #9E9E9E 0%, #757575 100%);">Cancel</button>
                </form>
            </div>
        </div>
    </main>
    <footer>
        <p>&copy; 2023 Food Recipe System</p>
    </footer>
    <script src="script.js"></script>
    <script>
        // Image upload functionality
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
                uploadArea.querySelector('p').textContent = 'Image selected: ' + file.name;
            }
        }

        function editRecipe(id) {
            // Fetch recipe data via AJAX or redirect to edit page
            // For simplicity, we'll use a simple approach - redirect to a separate edit page or fetch data
            window.location.href = 'edit_recipe.php?id=' + id;
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function deleteRecipe(id, title) {
            document.getElementById('delete_id').value = id;
            document.getElementById('deleteMessage').innerHTML = `Are you sure you want to delete recipe "<strong>${title}</strong>"? This action cannot be undone.`;
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const editModal = document.getElementById('editModal');
            const deleteModal = document.getElementById('deleteModal');
            if (event.target == editModal) {
                editModal.style.display = 'none';
            }
            if (event.target == deleteModal) {
                deleteModal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
