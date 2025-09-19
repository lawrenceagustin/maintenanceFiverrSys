<?php
require_once 'classloader.php';

$user = new User();
$category = new Category();

// Check if user is logged in and is a fiverr administrator
if (!$user->isLoggedIn() || !$user->isFiverrAdministrator()) {
    header("Location: ../login.php");
    exit();
}

$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_category':
                $category_name = trim($_POST['category_name']);
                $description = trim($_POST['description']);
                
                if (empty($category_name)) {
                    $error = "Category name is required.";
                } elseif ($category->categoryNameExists($category_name)) {
                    $error = "Category name already exists.";
                } else {
                    if ($category->createCategory($category_name, $description)) {
                        $message = "Category created successfully!";
                    } else {
                        $error = "Failed to create category.";
                    }
                }
                break;
                
            case 'create_subcategory':
                $category_id = $_POST['category_id'];
                $subcategory_name = trim($_POST['subcategory_name']);
                $description = trim($_POST['subcategory_description']);
                
                if (empty($subcategory_name)) {
                    $error = "Subcategory name is required.";
                } elseif ($category->subcategoryNameExists($subcategory_name, $category_id)) {
                    $error = "Subcategory name already exists in this category.";
                } else {
                    if ($category->createSubcategory($category_id, $subcategory_name, $description)) {
                        $message = "Subcategory created successfully!";
                    } else {
                        $error = "Failed to create subcategory.";
                    }
                }
                break;
                
            case 'update_category':
                $category_id = $_POST['category_id'];
                $category_name = trim($_POST['category_name']);
                $description = trim($_POST['description']);
                
                if (empty($category_name)) {
                    $error = "Category name is required.";
                } elseif ($category->categoryNameExists($category_name, $category_id)) {
                    $error = "Category name already exists.";
                } else {
                    if ($category->updateCategory($category_id, $category_name, $description)) {
                        $message = "Category updated successfully!";
                    } else {
                        $error = "Failed to update category.";
                    }
                }
                break;
                
            case 'update_subcategory':
                $subcategory_id = $_POST['subcategory_id'];
                $category_id = $_POST['category_id'];
                $subcategory_name = trim($_POST['subcategory_name']);
                $description = trim($_POST['subcategory_description']);
                
                if (empty($subcategory_name)) {
                    $error = "Subcategory name is required.";
                } elseif ($category->subcategoryNameExists($subcategory_name, $category_id, $subcategory_id)) {
                    $error = "Subcategory name already exists in this category.";
                } else {
                    if ($category->updateSubcategory($subcategory_id, $category_id, $subcategory_name, $description)) {
                        $message = "Subcategory updated successfully!";
                    } else {
                        $error = "Failed to update subcategory.";
                    }
                }
                break;
                
            case 'delete_category':
                $category_id = $_POST['category_id'];
                if ($category->deleteCategory($category_id)) {
                    $message = "Category and all its subcategories deleted successfully!";
                } else {
                    $error = "Failed to delete category.";
                }
                break;
                
            case 'delete_subcategory':
                $subcategory_id = $_POST['subcategory_id'];
                if ($category->deleteSubcategory($subcategory_id)) {
                    $message = "Subcategory deleted successfully!";
                } else {
                    $error = "Failed to delete subcategory.";
                }
                break;
        }
    }
}

// Get all categories and subcategories
$categories = $category->getAllCategories();
$subcategories = $category->getAllSubcategories();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Category Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="admin_dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="category_management.php">
                                <i class="fas fa-tags"></i> Category Management
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../freelancer/index.php">
                                <i class="fas fa-user-tie"></i> Switch to Freelancer
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../client/index.php">
                                <i class="fas fa-users"></i> Switch to Client
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../login.php?logout=1">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Category Management</h1>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Categories Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Categories</h5>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                                    <i class="fas fa-plus"></i> Add Category
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Description</th>
                                                <th>Subcategories</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($categories as $cat): ?>
                                                <tr>
                                                    <td><?php echo $cat['category_id']; ?></td>
                                                    <td><?php echo htmlspecialchars($cat['category_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($cat['description']); ?></td>
                                                    <td>
                                                        <?php
                                                        $subcats = $category->getSubcategoriesByCategory($cat['category_id']);
                                                        echo count($subcats);
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-warning" onclick="editCategory(<?php echo $cat['category_id']; ?>, '<?php echo htmlspecialchars($cat['category_name']); ?>', '<?php echo htmlspecialchars($cat['description']); ?>')">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-danger" onclick="deleteCategory(<?php echo $cat['category_id']; ?>, '<?php echo htmlspecialchars($cat['category_name']); ?>')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Subcategories Section -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Subcategories</h5>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSubcategoryModal">
                                    <i class="fas fa-plus"></i> Add Subcategory
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Category</th>
                                                <th>Description</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($subcategories as $subcat): ?>
                                                <tr>
                                                    <td><?php echo $subcat['subcategory_id']; ?></td>
                                                    <td><?php echo htmlspecialchars($subcat['subcategory_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($subcat['category_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($subcat['description']); ?></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-warning" onclick="editSubcategory(<?php echo $subcat['subcategory_id']; ?>, <?php echo $subcat['category_id']; ?>, '<?php echo htmlspecialchars($subcat['subcategory_name']); ?>', '<?php echo htmlspecialchars($subcat['description']); ?>')">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-danger" onclick="deleteSubcategory(<?php echo $subcat['subcategory_id']; ?>, '<?php echo htmlspecialchars($subcat['subcategory_name']); ?>')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Create Category Modal -->
    <div class="modal fade" id="createCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create_category">
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Category Name *</label>
                            <input type="text" class="form-control" id="category_name" name="category_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Create Subcategory Modal -->
    <div class="modal fade" id="createSubcategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Subcategory</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create_subcategory">
                        <div class="mb-3">
                            <label for="subcategory_category_id" class="form-label">Category *</label>
                            <select class="form-control" id="subcategory_category_id" name="category_id" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="subcategory_name" class="form-label">Subcategory Name *</label>
                            <input type="text" class="form-control" id="subcategory_name" name="subcategory_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="subcategory_description" class="form-label">Description</label>
                            <textarea class="form-control" id="subcategory_description" name="subcategory_description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Subcategory</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update_category">
                        <input type="hidden" name="category_id" id="edit_category_id">
                        <div class="mb-3">
                            <label for="edit_category_name" class="form-label">Category Name *</label>
                            <input type="text" class="form-control" id="edit_category_name" name="category_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Subcategory Modal -->
    <div class="modal fade" id="editSubcategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Subcategory</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update_subcategory">
                        <input type="hidden" name="subcategory_id" id="edit_subcategory_id">
                        <div class="mb-3">
                            <label for="edit_subcategory_category_id" class="form-label">Category *</label>
                            <select class="form-control" id="edit_subcategory_category_id" name="category_id" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_subcategory_name" class="form-label">Subcategory Name *</label>
                            <input type="text" class="form-control" id="edit_subcategory_name" name="subcategory_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_subcategory_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_subcategory_description" name="subcategory_description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Subcategory</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Category Modal -->
    <div class="modal fade" id="deleteCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="delete_category">
                        <input type="hidden" name="category_id" id="delete_category_id">
                        <p>Are you sure you want to delete the category "<span id="delete_category_name"></span>"?</p>
                        <p class="text-danger"><strong>Warning:</strong> This will also delete all subcategories under this category!</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Subcategory Modal -->
    <div class="modal fade" id="deleteSubcategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Subcategory</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="delete_subcategory">
                        <input type="hidden" name="subcategory_id" id="delete_subcategory_id">
                        <p>Are you sure you want to delete the subcategory "<span id="delete_subcategory_name"></span>"?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete Subcategory</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editCategory(id, name, description) {
            document.getElementById('edit_category_id').value = id;
            document.getElementById('edit_category_name').value = name;
            document.getElementById('edit_description').value = description;
            new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
        }

        function editSubcategory(id, categoryId, name, description) {
            document.getElementById('edit_subcategory_id').value = id;
            document.getElementById('edit_subcategory_category_id').value = categoryId;
            document.getElementById('edit_subcategory_name').value = name;
            document.getElementById('edit_subcategory_description').value = description;
            new bootstrap.Modal(document.getElementById('editSubcategoryModal')).show();
        }

        function deleteCategory(id, name) {
            document.getElementById('delete_category_id').value = id;
            document.getElementById('delete_category_name').textContent = name;
            new bootstrap.Modal(document.getElementById('deleteCategoryModal')).show();
        }

        function deleteSubcategory(id, name) {
            document.getElementById('delete_subcategory_id').value = id;
            document.getElementById('delete_subcategory_name').textContent = name;
            new bootstrap.Modal(document.getElementById('deleteSubcategoryModal')).show();
        }
    </script>
</body>
</html>
