<?php
// ===== Database Connection =====
$connect = new mysqli('localhost', 'root', '', 'phpblog');
if ($connect->connect_error) die('DB Error: ' . $connect->connect_error);

// ===== Handle Add User =====
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $connect->query("INSERT INTO users(name,email,password) VALUES('$name','$email','$password')");
    header('Location: users.php');
    exit();
}

// ===== Handle Edit User =====
if (isset($_POST['action']) && $_POST['action'] === 'edit' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $connect->query("UPDATE users SET name='$name', email='$email' WHERE id=$id");
    header('Location: users.php');
    exit();
}

// ===== Handle Delete User =====
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    $connect->query("DELETE FROM users WHERE id=$id");
    header('Location: users.php');
    exit();
}

// ===== Fetch Users =====
$users = $connect->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Users Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#eef1f5; }
.card { border-radius:18px; margin-bottom:20px; }
.btn-primary, .btn-warning, .btn-danger, .btn-success { border-radius:10px; padding:8px 18px; }
.table { border-radius:15px; overflow:hidden; }
.header-bar { background:white; padding:20px; border-radius:20px; margin-bottom:20px; box-shadow:0 4px 10px rgba(0,0,0,0.05); }
</style>
</head>
<body class="p-4">
<div class="container">

<div class="header-bar d-flex justify-content-between align-items-center">
    <h2 class="m-0">Users Management</h2>
</div>

<!-- ===== Add User Form ===== -->
<div class="card shadow p-4">
<h4>Add New User</h4>
<form method="POST">
    <input type="hidden" name="action" value="add">
    <input class="form-control mb-3" type="text" name="name" placeholder="Name" required>
    <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-success w-100">Add User</button>
</form>
</div>

<!-- ===== Users Table ===== -->
<div class="card shadow p-4">
<h4 class="mb-3">Users List</h4>
<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $users->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <!-- ===== Edit Form Inline ===== -->
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
                <a class="btn btn-danger btn-sm" href="users.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>

                <!-- ===== Modal for Edit ===== -->
                <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <form method="POST">
                        <div class="modal-body">
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input class="form-control mb-3" type="text" name="name" value="<?= $row['name'] ?>" required>
                            <input class="form-control mb-3" type="email" name="email" value="<?= $row['email'] ?>" required>
                        </div>
                        <div class="modal-footer">
                          <button type="submit" class="btn btn-warning w-100">Save Changes</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
</body>
</html>
