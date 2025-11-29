<?php
include 'ad-header.php';
include 'db-connect.php';
?>

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
}

/* Content next to sidebar */
.cat-content {
    margin-left: 50px; /* sidebar width */
    width: calc(100% - 250px);
    min-height: 100vh;
    padding: 20px;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: flex-start;
}

/* Heading */
.cat-content h2 {
    margin-bottom: 15px;
    color: #333;
}

/* Professional Table */
.category-table {
    width: 90%; /* slightly smaller */
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    font-size: 14px; /* slightly smaller font */
}

.category-table th, .category-table td {
    padding: 10px 12px; /* smaller padding */
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.category-table th {
    background-color: #007bff;
    color: #fff;
    text-transform: uppercase;
    font-size: 13px;
}

.category-table tr:nth-child(even) {
    background-color: #f9f9f9;
}

.category-table tr:hover {
    background-color: #e6f0ff;
}

/* Action buttons */
.action-btn {
    padding: 5px 10px;
    border-radius: 5px;
    text-decoration: none;
    color: #fff;
    font-size: 13px;
    margin-right: 5px;
    transition: background 0.3s;
}

.action-edit {
    background-color: #28a745; /* green */
}

.action-edit:hover {
    background-color: #218838;
}

.action-delete {
    background-color: #dc3545; /* red */
}

.action-delete:hover {
    background-color: #c82333;
}
</style>

<div class="cat-content">
    <h2>📂 Categories List</h2>

    <table class="category-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>".htmlspecialchars($row['category_name'])."</td>
                        <td>
                            <a href='edit-category.php?id={$row['id']}' class='action-btn action-edit'>Edit</a>
                            <a href='delete-category.php?id={$row['id']}' class='action-btn action-delete' onclick=\"return confirm('Are you sure you want to delete this category?');\">Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3' style='text-align:center;'>No categories found</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>
