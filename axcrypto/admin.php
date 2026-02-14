<?php
require 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit;
}

// Handle balance addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_balance'])) {
    $user_id = $_POST['user_id'];
    $amount = $_POST['amount'];
    $stmt = $pdo->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?");
    $stmt->execute([$amount, $user_id]);
}

// Handle seller approval
if (isset($_GET['approve_seller'])) {
    $app_id = $_GET['approve_seller'];
    // Fetch application details and insert into sellers table
    $stmt = $pdo->prepare("SELECT * FROM seller_applications WHERE id = ?");
    $stmt->execute([$app_id]);
    $app = $stmt->fetch();
    if ($app) {
        // For demo, we set default methods
        $methods = "Bkash,Nagad,Rocket"; // you could let admin choose
        $ins = $pdo->prepare("INSERT INTO sellers (phone, methods, verified) VALUES (?,?,1)");
        $ins->execute([$app['phone'], $methods]);
        // Update application status
        $pdo->prepare("UPDATE seller_applications SET status='approved' WHERE id=?")->execute([$app_id]);
    }
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { background: #0c0f15; color: white; font-family: Inter; padding: 20px; }
        table { width:100%; border-collapse: collapse; background:#1a1e26; margin:20px 0; }
        th,td { padding:12px; text-align:left; border-bottom:1px solid #333; }
        .btn { background: #f0b90b; color: black; padding: 6px 12px; border-radius: 20px; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Admin Panel</h1>
    <p><a href="logout.php">Logout</a></p>

    <h2>Users</h2>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Wallet</th><th>Role</th><th>Action</th></tr>
        <?php
        $users = $pdo->query("SELECT * FROM users")->fetchAll();
        foreach ($users as $u) {
            echo "<tr>
                <td>{$u['id']}</td>
                <td>{$u['fullname']}</td>
                <td>{$u['email']}</td>
                <td>\${$u['wallet_balance']}</td>
                <td>{$u['role']}</td>
                <td>
                    <form method='post' style='display:flex; gap:5px;'>
                        <input type='hidden' name='user_id' value='{$u['id']}'>
                        <input type='number' name='amount' placeholder='$' step='0.01' required>
                        <button type='submit' name='add_balance' class='btn'>Add $</button>
                    </form>
                </td>
            </tr>";
        }
        ?>
    </table>

    <h2>Buy Orders (Pending)</h2>
    <table>
        <tr><th>User</th><th>Seller</th><th>USD</th><th>BDT</th><th>TrxID</th><th>Status</th><th>Action</th></tr>
        <?php
        $orders = $pdo->query("SELECT o.*, u.fullname FROM buy_orders o JOIN users u ON o.user_id = u.id WHERE o.status='pending'")->fetchAll();
        foreach ($orders as $o) {
            echo "<tr>
                <td>{$o['fullname']}</td>
                <td>{$o['seller_phone']}</td>
                <td>\${$o['usd_amount']}</td>
                <td>{$o['bdt_amount']} BDT</td>
                <td>{$o['transaction_id']}</td>
                <td>{$o['status']}</td>
                <td>
                    <a href='?complete_order={$o['id']}' class='btn'>Mark completed</a>
                </td>
            </tr>";
        }
        ?>
    </table>

    <h2>Seller Applications</h2>
    <table>
        <tr><th>Name</th><th>Phone</th><th>NID</th><th>Passport</th><th>Cheque</th><th>Status</th><th>Action</th></tr>
        <?php
        $apps = $pdo->query("SELECT * FROM seller_applications WHERE status='pending'")->fetchAll();
        foreach ($apps as $a) {
            echo "<tr>
                <td>{$a['fullname']}</td>
                <td>{$a['phone']}</td>
                <td><a href='{$a['nid_path']}' target='_blank'>View</a></td>
                <td><a href='{$a['passport_path']}' target='_blank'>View</a></td>
                <td><a href='{$a['cheque_path']}' target='_blank'>View</a></td>
                <td>{$a['status']}</td>
                <td><a href='?approve_seller={$a['id']}' class='btn'>Approve</a></td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>