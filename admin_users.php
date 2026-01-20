<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

include 'db_connection.php';

// Handle user actions
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_user'])) {
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];

        $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
        if ($conn->query($sql) === TRUE) {
            $message = "User added successfully!";
        } else {
            $message = "Error: " . $sql . "<br>" . $conn->error;
        }
    } elseif (isset($_POST['edit_user'])) {
        $id = $_POST['id'];
        $username = $_POST['username'];
        $role = $_POST['role'];

        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql = "UPDATE users SET username='$username', password='$password', role='$role' WHERE id=$id";
        } else {
            $sql = "UPDATE users SET username='$username', role='$role' WHERE id=$id";
        }
        if ($conn->query($sql) === TRUE) {
            $message = "User updated successfully!";
        } else {
            $message = "Error: " . $sql . "<br>" . $conn->error;
        }
    } elseif (isset($_POST['delete_user'])) {
        $id = $_POST['delete_id'];

        $sql = "DELETE FROM users WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            $message = "User deleted successfully!";
        } else {
            $message = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

$sql = "SELECT id, username, role FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - User Management - Food Recipe System</title>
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
        <h2 style="color: #ff6b35; text-align: center; margin-bottom: 30px;">👥 User Management Dashboard</h2>

        <?php if ($message) { ?>
            <div style="background: rgba(76, 175, 80, 0.1); color: #4CAF50; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <!-- Add User Form -->
        <div style="background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 30px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
            <h3 style="color: #ff6b35; margin-bottom: 20px;">➕ Add New User</h3>
            <form method="post" action="admin_users.php" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div>
                    <label for="username" style="display: block; margin-bottom: 5px; font-weight: 500;">Username:</label>
                    <input type="text" id="username" name="username" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                </div>
                <div>
                    <label for="password" style="display: block; margin-bottom: 5px; font-weight: 500;">Password:</label>
                    <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                </div>
                <div>
                    <label for="role" style="display: block; margin-bottom: 5px; font-weight: 500;">Role:</label>
                    <select id="role" name="role" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div style="display: flex; align-items: end;">
                    <button type="submit" name="add_user" class="btn" style="width: 100%;">Add User</button>
                </div>
            </form>
        </div>

        <!-- User List -->
        <div style="background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 30px; border-radius: 15px; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
            <h3 style="color: #ff6b35; margin-bottom: 20px;">📋 User List</h3>
            <?php if ($result->num_rows > 0) { ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; margin: 20px 0; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-radius: 10px; overflow: hidden; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%); color: white;">
                                <th style="padding: 15px; text-align: left; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">ID</th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Username</th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Role</th>
                                <th style="padding: 15px; text-align: left; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()) { ?>
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.3s ease;" onmouseover="this.style.background='rgba(255, 107, 53, 0.05)'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 15px;"><?php echo $row["id"]; ?></td>
                                    <td style="padding: 15px;"><?php echo $row["username"]; ?></td>
                                    <td style="padding: 15px;">
                                        <span style="background: <?php echo $row["role"] == 'admin' ? 'linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%)' : 'linear-gradient(135deg, #4CAF50 0%, #45a049 100%)'; ?>; color: white; padding: 5px 10px; border-radius: 15px; font-size: 0.8em; font-weight: 500;">
                                            <?php echo ucfirst($row["role"]); ?>
                                        </span>
                                    </td>
                                    <td style="padding: 15px;">
                                        <button onclick="editUser(<?php echo $row['id']; ?>, '<?php echo $row['username']; ?>', '<?php echo $row['role']; ?>')" class="btn" style="background: linear-gradient(135deg, #ff8c42 0%, #ff6b35 100%); margin-right: 5px; padding: 5px 10px; font-size: 0.8em;">Edit</button>
                                        <button onclick="deleteUser(<?php echo $row['id']; ?>, '<?php echo $row['username']; ?>')" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8em;">Delete</button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <p style="text-align: center; color: #666; font-style: italic;">No users found.</p>
            <?php } ?>
        </div>

        <!-- Edit User Modal (Hidden by default) -->
        <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; backdrop-filter: blur(5px);">
            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 15px; box-shadow: 0 8px 32px rgba(0,0,0,0.3); min-width: 400px;">
                <h3 style="color: #ff6b35; margin-bottom: 20px; text-align: center;">✏️ Edit User</h3>
                <form method="post" action="admin_users.php" id="editForm">
                    <input type="hidden" id="edit_id" name="id">
                    <div style="margin-bottom: 15px;">
                        <label for="edit_username" style="display: block; margin-bottom: 5px; font-weight: 500;">Username:</label>
                        <input type="text" id="edit_username" name="username" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label for="edit_password" style="display: block; margin-bottom: 5px; font-weight: 500;">New Password (leave empty to keep current):</label>
                        <input type="password" id="edit_password" name="password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label for="edit_role" style="display: block; margin-bottom: 5px; font-weight: 500;">Role:</label>
                        <select id="edit_role" name="role" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="edit_user" class="btn" style="flex: 1;">Update User</button>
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
                <form method="post" action="admin_users.php" id="deleteForm" style="display: inline;">
                    <input type="hidden" id="delete_id" name="delete_id">
                    <button type="submit" name="delete_user" class="btn btn-danger" style="margin-right: 10px;">Delete</button>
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
        function editUser(id, username, role) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_role').value = role;
            document.getElementById('edit_password').value = ''; // Clear password field
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function deleteUser(id, username) {
            document.getElementById('delete_id').value = id;
            document.getElementById('deleteMessage').innerHTML = `Are you sure you want to delete user "<strong>${username}</strong>"? This action cannot be undone.`;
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
