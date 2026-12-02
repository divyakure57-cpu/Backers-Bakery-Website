<?php
$conn = new mysqli("localhost", "root", "", "backers_db");

// Fetch Orders
$orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");

// Dashboard Counts
$pending = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='Pending'")->fetch_assoc()['total'];
$accepted = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='Accepted'")->fetch_assoc()['total'];
$delivered = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='Delivered'")->fetch_assoc()['total'];
$cancelled = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='Cancelled'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Backers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center mb-4 text-danger">🍰 Backers Order Management Dashboard</h2>

    <!-- SUCCESS / ERROR MESSAGE -->
    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-<?= $_GET['type'] ?? 'success' ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_GET['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Dashboard Cards -->
    <div class="row mb-4 text-center">
        <div class="col-md-3">
            <div class="card shadow p-3 bg-warning text-dark">
                <h6>Pending</h6>
                <h3><?= $pending ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow p-3 bg-primary text-white">
                <h6>Accepted</h6>
                <h3><?= $accepted ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow p-3 bg-success text-white">
                <h6>Delivered</h6>
                <h3><?= $delivered ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow p-3 bg-danger text-white">
                <h6>Cancelled</h6>
                <h3><?= $cancelled ?></h3>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card shadow-lg p-4">
        <h4 class="mb-3">All Orders</h4>

        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Cake</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>

            <?php while($row = $orders->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['cake']) ?></td>
                    <td><?= htmlspecialchars($row['address']) ?></td>

                    <td>
                        <?php
                        switch($row['status']){
                            case "Pending":
                                echo "<span class='badge bg-warning text-dark'>Pending</span>";
                                break;
                            case "Accepted":
                                echo "<span class='badge bg-primary'>Accepted</span>";
                                break;
                            case "Preparing":
                                echo "<span class='badge bg-info text-dark'>Preparing</span>";
                                break;
                            case "Out for Delivery":
                                echo "<span class='badge bg-secondary'>Out for Delivery</span>";
                                break;
                            case "Delivered":
                                echo "<span class='badge bg-success'>Delivered</span>";
                                break;
                            case "Cancelled":
                                echo "<span class='badge bg-danger'>Cancelled</span>";
                                break;
                            default:
                                echo "<span class='badge bg-dark'>Unknown</span>";
                        }
                        ?>
                    </td>

                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                Change
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="update_status.php?id=<?= $row['id'] ?>&status=Accepted">Accept</a></li>
                                <li><a class="dropdown-item" href="update_status.php?id=<?= $row['id'] ?>&status=Preparing">Preparing</a></li>
                                <li><a class="dropdown-item" href="update_status.php?id=<?= $row['id'] ?>&status=Out for Delivery">Out for Delivery</a></li>
                                <li><a class="dropdown-item" href="update_status.php?id=<?= $row['id'] ?>&status=Delivered">Delivered</a></li>
                                <li><a class="dropdown-item text-danger" href="update_status.php?id=<?= $row['id'] ?>&status=Cancelled">Cancel</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
            <?php } ?>

            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>