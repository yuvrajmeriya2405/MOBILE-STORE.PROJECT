<?php
session_start();
include 'db.php';
include 'header.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch all orders of logged-in user
$sql = "SELECT o.id, o.total_amount, o.payment_method, o.order_status, o.created_at, 
               p.product_name, p.product_image 
        FROM orders o
        JOIN products p ON o.product_id = p.id
        WHERE o.user_id = ?
        ORDER BY o.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders</title>
<style>
/* Your existing CSS for table and page styling */
body { font-family: 'Poppins', sans-serif; background: #f8f9fa; margin:0; padding:0; }
.container { max-width: 1000px; margin:40px auto; background:#fff; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.08); padding:25px; }
h2 { text-align:center; color:#333; margin-bottom:20px; }
.download-btn { background:#007bff; color:#fff; padding:8px 18px; border:none; border-radius:6px; font-weight:600; cursor:pointer; transition:0.3s; margin-bottom:20px; }
.download-btn:hover { background:#0056b3; }
table { width:100%; border-collapse:collapse; text-align:center; }
th { background: linear-gradient(90deg, #1a73e8, #673ab7); color:#fff; padding:12px; font-size:15px; text-transform:uppercase; }
td { padding:12px; border-bottom:1px solid #eee; vertical-align:middle; }
tr:hover { background:#f1f7ff; }
img { width:60px; height:60px; object-fit:cover; border-radius:10px; }
.status { font-weight:600; padding:6px 12px; border-radius:20px; color:#fff; }
.pending { background:#ffc107; }       /* Yellow */
.processing { background:#17a2b8; }    /* Blue */
.delivered { background:#28a745; }     /* Green */
.empty { text-align:center; color:#777; font-size:18px; margin-top:40px; }
@media(max-width:800px){
    table, thead, tbody, th, td, tr { display:block; }
    tr { margin-bottom:15px; }
    td { text-align:right; padding-left:50%; position:relative; }
    td::before { content: attr(data-label); position:absolute; left:15px; width:45%; text-align:left; font-weight:600; }
    th { display:none; }
    img { width:50px; height:50px; }
}
</style>

<!-- Include html2pdf.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>

<div class="container">
    <h2>📦 My Orders</h2>

    <!-- PDF Download Button -->
    <button type="button" class="download-btn" onclick="generatePDF()">
        <i class="fa fa-file-pdf-o"></i> Download PDF
    </button>

    <?php if ($result->num_rows > 0): ?>
    <div id="ordersTable">
        <table id="myTable">
            <tr>
                <th>Product</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
            <?php 
                $statusClass = strtolower($row['order_status']); 
                $imgPath = 'admin/uploads/'.htmlspecialchars($row['product_image']);
            ?>
            <tr>
                <td style="display:flex;align-items:center;gap:10px;" data-label="Product">
                    <img src="<?php echo $imgPath; ?>" alt="Product">
                    <?php echo htmlspecialchars($row['product_name']); ?>
                </td>
                <td data-label="Total">₹<?php echo number_format($row['total_amount'], 2); ?></td>
                <td data-label="Payment"><?php echo htmlspecialchars($row['payment_method']); ?></td>
                <td data-label="Status">
                    <span class="status <?php echo $statusClass; ?>">
                        <?php echo htmlspecialchars($row['order_status']); ?>
                    </span>
                </td>
                <td data-label="Date"><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <?php else: ?>
        <p class="empty">You have not placed any orders yet.</p>
    <?php endif; ?>
</div>

<script type="text/javascript">
function generatePDF() {
    var element = document.getElementById('ordersTable');
    var opt = {
        margin: 0.5,
        filename: 'My_Orders.pdf',
        image: { type: 'jpeg', quality: 1 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(element).save();
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>
