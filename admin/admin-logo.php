<?php
include 'ad-header.php';
include 'db-connect.php';

// Ensure settings table has one record
$check = mysqli_query($conn, "SELECT * FROM settings WHERE id = 1");
if (mysqli_num_rows($check) == 0) {
    mysqli_query($conn, "INSERT INTO settings (id, site_logo) VALUES (1, 'uploads/default-logo.png')");
}

// Handle logo upload
if (isset($_POST['submit'])) {
    $target_dir = "../uploads/"; // store logo outside admin folder
    if (!is_dir($target_dir))
        mkdir($target_dir, 0777, true);

    $file_name = basename($_FILES["logo"]["name"]);
    $target_file = $target_dir . $file_name;
    $file_ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($file_ext, $allowed)) {
        echo "<script>alert('Only image files allowed!');</script>";
    } elseif (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
        // Update DB path (relative for frontend)
        $relative_path = "uploads/" . $file_name;
        $sql = "UPDATE settings SET site_logo = '$relative_path' WHERE id = 1";
        mysqli_query($conn, $sql);
        echo "<script>alert('Logo updated successfully!');</script>";
    } else {
        echo "<script>alert('Error uploading file!');</script>";
    }
}

// Fetch current logo
$result = mysqli_query($conn, "SELECT site_logo FROM settings WHERE id = 1");
$row = mysqli_fetch_assoc($result);
$current_logo = $row ? $row['site_logo'] : 'uploads/default-logo.png';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update Website Logo | Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
           font-family: 'Poppins', sans-serif;
      background: #fff;
      margin: 0;
      display: flex;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background: #fff;
            padding: 30px 25px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 25px;
            color: #222;
        }

        h1 i {
            color: #007bff;
            margin-right: 8px;
        }

        form {
            text-align: left;
        }

        label {
            font-weight: 600;
            color: #333;
            display: block;
            margin-bottom: 6px;
        }

        input[type="file"],
        input[type="text"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        input[type="submit"] {
            width: 100%;
            background: #007bff;
            color: white;
            font-size: 16px;
            border: none;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #0056b3;
        }

        .preview {
            text-align: center;
            margin-bottom: 15px;
        }

        .preview img {
            width: 160px;
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 5px;
            background: #fafafa;
        }

        .footer-text {
            text-align: center;
            margin-top: 10px;
            font-size: 13px;
            color: #777;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1><i class="fas fa-image"></i> Update Website Logo</h1>

        <form method="POST" enctype="multipart/form-data">
            <div class="preview">
                <label>Current Logo:</label><br>
                <img src="../<?php echo $current_logo; ?>" alt="Current Logo">
            </div>

            <label>Logo Path:</label>
            <input type="text" value="<?php echo $current_logo; ?>" readonly>

            <label>Upload New Logo:</label>
            <input type="file" name="logo" accept="image/*" required>

            <input type="submit" name="submit" value="Upload New Logo">
        </form>

        <p class="footer-text">© <?php echo date('Y'); ?> Mobile Store Admin Panel</p>
    </div>
</body>

</html>
