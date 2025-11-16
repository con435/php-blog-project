<?php
require_once '../config/database.php';
include 'includes/Header.php';
include 'includes/sidebar.php';
// ===== Handle Add Category =====
$message = '';
$message_type = '';
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if (empty($name)) {
        $message = 'Category name is required!';
        $message_type = 'danger';
    } else {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $description]);
        $message = 'Category added successfully!';
        $message_type = 'success';
    }
}
// ===== Handle Edit Category =====
if (isset($_POST['action']) && $_POST['action'] === 'edit' && isset($_POST['id'])) {
    $edit_id = (int) $_POST['id'];
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if (empty($name)) {
        $message = 'Category name is required!';
        $message_type = 'danger';
    } else {
        $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        $stmt->execute([$name, $description, $edit_id]);
        $message = 'Category updated successfully!';
        $message_type = 'success';
    }
}
// ===== Handle Delete Category =====
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$del_id]);
    $message = 'Category deleted successfully!';
    $message_type = 'success';
}
// ===== Fetch All Categories =====
$stmt = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
<div class="py-4">

    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
        <h1 class="h2"><i class="bi bi-tags"></i> Category Management</h1>
    </div>

    <!-- ===== Messages ===== -->
    <?php if($message): ?>
        <div class="alert alert-<?= $message_type ?>"><?= $message ?></div>
    <?php endif; ?>

    <!-- ===== Add Category Form ===== -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Add New Category</h5>
        </div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <input type="hidden" name="action" value="add">
                <div class="col-md-4">
                    <label class="form-label">Category Name *</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Description</label>
                    <input type="text" class="form-control" name="description">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Add</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===== Categories Table ===== -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">All Categories</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($categories as $cat): ?>
                        <tr>
                            <td><?= $cat['id'] ?></td>
                            <td><?= $cat['name'] ?></td>
                            <td><?= $cat['description'] ?></td>
                            <td><?= $cat['created_at'] ?></td>
                            <td>
                                <!-- Edit Modal Trigger -->
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $cat['id'] ?>"><i class="bi bi-pencil"></i> Edit</button>
                                <a href="categories.php?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')"><i class="bi bi-trash"></i> Delete</a>
                                <!-- Edit Modal -->
                                <div class="modal fade" id="editModal<?= $cat['id'] ?>" tabindex="-1" aria-hidden="true">
                                  <div class="modal-dialog">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title">Edit Category</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                      </div>
                                      <form method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="action" value="edit">
                                            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                                            <input type="text" class="form-control mb-3" name="name" value="<?= $cat['name'] ?>" required>
                                            <input type="text" class="form-control mb-3" name="description" value="<?= $cat['description'] ?>">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-warning w-100"><i class="bi bi-pencil-square"></i> Update</button>
                                        </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>

                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</main>
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
