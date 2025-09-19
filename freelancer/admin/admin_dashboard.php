<?php
require_once 'classloader.php';

$user = new User();
$category = new Category();
$proposal = new Proposal();

// Check if user is logged in and is a fiverr administrator
if (!$user->isLoggedIn() || !$user->isFiverrAdministrator()) {
    header("Location: ../login.php");
    exit();
}

// Get statistics
$categories = $category->getAllCategories();
$subcategories = $category->getAllSubcategories();
$proposals = $proposal->getProposals();
$users = $user->getUsers();

$totalCategories = count($categories);
$totalSubcategories = count($subcategories);
$totalProposals = count($proposals);
$totalUsers = count($users);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h4><i class="fas fa-crown text-warning"></i> Admin Panel</h4>
                        <small class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></small>
                    </div>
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
                    <h1 class="h2">Admin Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Categories</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalCategories; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-tags fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Total Subcategories</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalSubcategories; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-list fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Total Proposals</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalProposals; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Total Users</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalUsers; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <a href="category_management.php" class="btn btn-primary btn-lg w-100">
                                            <i class="fas fa-tags"></i><br>
                                            Manage Categories
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="../freelancer/index.php" class="btn btn-success btn-lg w-100">
                                            <i class="fas fa-user-tie"></i><br>
                                            Switch to Freelancer
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="../client/index.php" class="btn btn-info btn-lg w-100">
                                            <i class="fas fa-users"></i><br>
                                            Switch to Client
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="../login.php?logout=1" class="btn btn-danger btn-lg w-100">
                                            <i class="fas fa-sign-out-alt"></i><br>
                                            Logout
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Categories -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Recent Categories</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($categories)): ?>
                                    <p class="text-muted">No categories found. <a href="category_management.php">Create your first category</a></p>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Subcategories</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach (array_slice($categories, 0, 5) as $cat): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($cat['category_name']); ?></td>
                                                        <td>
                                                            <?php
                                                            $subcats = $category->getSubcategoriesByCategory($cat['category_id']);
                                                            echo count($subcats);
                                                            ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Recent Proposals</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($proposals)): ?>
                                    <p class="text-muted">No proposals found.</p>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>User</th>
                                                    <th>Category</th>
                                                    <th>Price Range</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach (array_slice($proposals, 0, 5) as $prop): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($prop['username']); ?></td>
                                                        <td>
                                                            <?php 
                                                            if ($prop['category_name']) {
                                                                echo htmlspecialchars($prop['category_name']);
                                                                if ($prop['subcategory_name']) {
                                                                    echo ' - ' . htmlspecialchars($prop['subcategory_name']);
                                                                }
                                                            } else {
                                                                echo 'Uncategorized';
                                                            }
                                                            ?>
                                                        </td>
                                                        <td>$<?php echo $prop['min_price']; ?> - $<?php echo $prop['max_price']; ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
