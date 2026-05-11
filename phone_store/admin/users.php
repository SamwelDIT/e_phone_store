<?php
include "../includes/admin_auth.php";
include "../includes/db.php";

// Change role
if (isset($_POST['change_role'])) {
    $user_id = $_POST['user_id'];
    $role = $_POST['role'];

    mysqli_query($conn, "UPDATE users SET role='$role' WHERE id=$user_id");
}

// Delete user
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    header("Location: users.php");
    exit();
}

// Fetch users
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <style>
        body { font-family: Arial; background:#f4f4f4; margin:0; }
        .nav {
            background:#222;
            padding:15px;
        }
        .nav a {
            color:white;
            margin-right:20px;
            text-decoration:none;
            font-weight:bold;
        }
        table {
            width:95%;
            margin:20px auto;
            border-collapse:collapse;
            background:white;
        }
        th, td {
            padding:10px;
            border:1px solid #ddd;
            text-align:center;
        }
        th { background:#333; color:white; }
        button {
            padding:5px 10px;
            background:#28a745;
            color:white;
            border:none;
            border-radius:4px;
            cursor:pointer;
        }
        .delete {
            background:#dc3545;
        }
    </style>
</head>

<body>

<!-- NAV -->
<div class="nav">
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="view_products.php">📦 Products</a>
    <a href="orders.php">🧾 Orders</a>
    <a href="users.php">👥 Users</a>
    <a href="logout.php" style="float:right;color:#ff5252;">🚪 Logout</a>
</div>

<h2 style="margin:20px;">👥 User Management</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Change Role</th>
    <th>Action</th>
</tr>

<?php while ($user = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $user['id'] ?></td>
    <td><?= $user['name'] ?></td>
    <td><?= $user['email'] ?></td>
    <td><strong><?= $user['role'] ?></strong></td>

    <td>
        <form method="POST">
            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
            <select name="role">
                <option <?= $user['role']=='user'?'selected':'' ?>>user</option>
                <option <?= $user['role']=='admin'?'selected':'' ?>>admin</option>
            </select>
            <button name="change_role">Update</button>
        </form>
    </td>

    <td>
        <?php if ($user['role'] != 'admin') { ?>
            <a class="delete" href="users.php?delete=<?= $user['id'] ?>"
               onclick="return confirm('Delete this user?')">
               ❌ Delete
            </a>
        <?php } else { echo "—"; } ?>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
