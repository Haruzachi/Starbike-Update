<?php
session_start();
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../config/auth.php"; // Authentication check

// ✅ Only admin can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    echo "<p class='text-red-500 text-center'>Access denied.</p>";
    exit;
}

// ✅ Fetch all ledger records with checkout details
$sql = "SELECT l.*, c.product_name, c.full_name AS customer
        FROM ledger l
        JOIN checkout c ON c.id = l.checkout_id
        ORDER BY l.created_at DESC";

$result = $conn->query($sql);

if ($result->num_rows > 0):
?>
    <div class="overflow-x-auto max-h-[75vh]">
        <table class="min-w-full border-collapse border border-gray-300 text-sm">
            <thead class="sticky top-0 bg-gray-100">
                <tr>
                    <th class="border border-gray-300 px-3 py-2">ID</th>
                    <th class="border border-gray-300 px-3 py-2">Customer</th>
                    <th class="border border-gray-300 px-3 py-2">Product</th>
                    <th class="border border-gray-300 px-3 py-2">Address</th>
                    <th class="border border-gray-300 px-3 py-2">Contact No</th>
                    <th class="border border-gray-300 px-3 py-2">Co-Maker</th>
                    <th class="border border-gray-300 px-3 py-2">Invoice #</th>
                    <th class="border border-gray-300 px-3 py-2">Invoice Date</th>
                    <th class="border border-gray-300 px-3 py-2">OR #</th>
                    <th class="border border-gray-300 px-3 py-2">OR Date</th>
                    <th class="border border-gray-300 px-3 py-2">Chassis #</th>
                    <th class="border border-gray-300 px-3 py-2">Engine #</th>
                    <th class="border border-gray-300 px-3 py-2">Color</th>
                    <th class="border border-gray-300 px-3 py-2">Model</th>
                    <th class="border border-gray-300 px-3 py-2">Year</th>
                    <th class="border border-gray-300 px-3 py-2">Down Payment</th>
                    <th class="border border-gray-300 px-3 py-2">PN Value</th>
                    <th class="border border-gray-300 px-3 py-2">TCP</th>
                    <th class="border border-gray-300 px-3 py-2">Terms</th>
                    <th class="border border-gray-300 px-3 py-2">Monthly Installment</th>
                    <th class="border border-gray-300 px-3 py-2">Remarks</th>
                    <th class="border border-gray-300 px-3 py-2">Created At</th>
                    <th class="border border-gray-300 px-3 py-2">Updated At</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 px-3 py-2"><?= $row['id'] ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['customer_name']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['product_name']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['address']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['contact_no']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['co_maker']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['invoice_no']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= $row['invoice_date'] ? date("Y-m-d", strtotime($row['invoice_date'])) : '' ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['or_no']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= $row['or_date'] ? date("Y-m-d", strtotime($row['or_date'])) : '' ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['chassis_no']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['engine_no']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['color']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['model']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['year']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= number_format($row['dp'], 2) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= number_format($row['pn_value'], 2) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= number_format($row['tcp'], 2) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['terms']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= number_format($row['monthly_installment'], 2) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($row['remarks']) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= date("Y-m-d H:i", strtotime($row['created_at'])) ?></td>
                    <td class="border border-gray-300 px-3 py-2"><?= date("Y-m-d H:i", strtotime($row['updated_at'])) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php
else:
    echo "<p class='text-center text-gray-500 py-4'>No ledger records found.</p>";
endif;
?>