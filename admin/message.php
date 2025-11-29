<?php
// admin-contact.php
include 'db-connect.php';
include 'ad-header.php'; // admin header/sidebar
$sql = "SELECT * FROM contact_submissions ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="dashboard-main">
    <h1>Contact Us Message</h1>
    <table class="admin-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Submitted At</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['subject']); ?></td>
            <td><?php echo htmlspecialchars($row['message']); ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<style>
      body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      display: flex;
  }
.dashboard-main {
    padding: 30px;
    font-family: 'Poppins', sans-serif;
    background: #f4f6f8;
    min-height: 90vh;
}

.dashboard-main h1 {
    color: #0d47a1;
    margin-bottom: 25px;
    font-size: 28px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    border-radius: 10px;
    overflow: hidden;
}

.admin-table thead tr {
    background: #1976d2;
    color: #fff;
    text-align: left;
}

.admin-table th, .admin-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #e0e0e0;
}

.admin-table tbody tr:hover {
    background: #f1f1f1;
}

.admin-table tbody tr:nth-child(even) {
    background: #f9f9f9;
}

.admin-table th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 14px;
}

.admin-table td {
    font-size: 14px;
    color: #333;
    vertical-align: top;
}

@media(max-width:768px){
    .admin-table, .admin-table thead, .admin-table tbody, .admin-table th, .admin-table td, .admin-table tr {
        display: block;
    }
    .admin-table thead tr {
        display: none;
    }
    .admin-table tbody tr {
        margin-bottom: 15px;
        border: 1px solid #ddd;
        padding: 10px;
        border-radius: 8px;
        background: #fff;
    }
    .admin-table td {
        text-align: right;
        padding-left: 50%;
        position: relative;
    }
    .admin-table td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: 45%;
        padding-left: 0;
        font-weight: bold;
        text-align: left;
    }
}
</style>

