<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="gu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories | Mobile Store</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Section styling */
        .brands-section {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
            font-family: 'Poppins', sans-serif;
        }

        /* Section title */
        .section-title {
            text-align: center;
            font-size: 30px;
            font-weight: 600;
            color: #007bff;
            margin-bottom: 40px;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: #007bff;
            margin: 10px auto 0;
            border-radius: 2px;
        }

        /* Category buttons container */
        .brand-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            margin-bottom: 50px;
        }

        /* Individual category button */
        .brand-card {
            min-width: 120px;
            max-width: 150px;
            height: 50px;
            background: linear-gradient(135deg, #007bff, #00bfff);
            color: #fff;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
            text-align: center;
            padding: 0 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            text-decoration: none;
        }
        .brand-card:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 6px 18px rgba(0,0,0,0.25);
            background: linear-gradient(135deg, #0056b3, #0099ff);
            text-decoration: none;
            color: #fff;
        }

        /* Plus button */
        .plus-btn {
            font-size: 28px;
            font-weight: bold;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            width: 50px;
            height: 50px;
            transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .plus-btn:hover {
            transform: scale(1.1);
            background: linear-gradient(135deg, #1e7e34, #17a673);
            box-shadow: 0 6px 18px rgba(0,0,0,0.25);
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<section class="brands-section">
    <h2 class="section-title">Categories</h2>

    <!-- First 5 categories -->
    <div class="brand-container">
        <?php
        $categories = [];
        $result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
        $count = 0;
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $count++;
                $categories[$row['id']] = $row['category_name'];
                if ($count <= 5) {
                    echo "<a href='all-products.php?category_id={$row['id']}' class='brand-card'>" . htmlspecialchars($row['category_name']) . "</a>";
                }
            }
        }
        ?>
        <?php if ($count > 5): ?>
            <div class="plus-btn" id="showAll">+</div>
        <?php endif; ?>
    </div>

    <!-- Extra categories (hidden initially) -->
    <div class="brand-container" id="extraCategories" style="display:none;">
        <?php
        $extraCount = 0;
        foreach ($categories as $id => $name) {
            $extraCount++;
            if ($extraCount > 5) {
                echo "<a href='all-products.php?category_id={$id}' class='brand-card'>" . htmlspecialchars($name) . "</a>";
            }
        }
        ?>
    </div>

</section>

<?php include 'footer.php'; ?>

<script>
    const showAllBtn = document.getElementById('showAll');
    const extraCategories = document.getElementById('extraCategories');
    const firstRow = document.querySelector('.brand-container');

    showAllBtn?.addEventListener('click', function () {
        const hiddenCategories = extraCategories.querySelectorAll('.brand-card');
        hiddenCategories.forEach(cat => {
            firstRow.insertBefore(cat, showAllBtn);
        });
        extraCategories.style.display = 'none';
        this.style.display = 'none';
    });
</script>

</body>
</html>
