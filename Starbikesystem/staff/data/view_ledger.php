<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../config/auth.php";

if (!isset($_GET['checkout_id'])) {
    die("Invalid request.");
}

$checkout_id = intval($_GET['checkout_id']);

/**
 * Fetch ledger record along with product info
 * Join checkout → products → ledger
 */
$sql = "
    SELECT l.*, c.product_id, p.category, c.product_name 
    FROM ledger l
    INNER JOIN checkout c ON l.checkout_id = c.id
    INNER JOIN products p ON c.product_id = p.id
    WHERE l.checkout_id = $checkout_id
    LIMIT 1
";

$result = $conn->query($sql);

if ($result->num_rows === 0) {
    die("No ledger found for this order.");
}

$ledger = $result->fetch_assoc();

/**
 * Generate a random plate number
 * Format: ABC-1234
 */
function generatePlateNumber() {
    $letters = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 3); // 3 random letters
    $numbers = rand(1000, 9999); // 4 random digits
    return $letters . '-' . $numbers;
}

/**
 * ✅ Generate plate number ONLY if product is motorcycle or e-bike
 */
$vehicle_categories = ['motorcycle', 'e-bike']; // Allowed categories for plate numbers
$is_vehicle = in_array(strtolower($ledger['category']), $vehicle_categories);

if ($is_vehicle && empty($ledger['plate_number'])) {
    $random_plate = generatePlateNumber();

    // Update database with the generated plate number
    $stmt = $conn->prepare("UPDATE ledger SET plate_number = ? WHERE checkout_id = ?");
    $stmt->bind_param("si", $random_plate, $checkout_id);
    if ($stmt->execute()) {
        $ledger['plate_number'] = $random_plate; // So it shows immediately
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Official Receipt & Certificate of Registration</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <style>
    body {
      background: #f5f5f5;
      font-family: Arial, sans-serif;
    }

    .or-cr-wrapper {
      max-width: 900px;
      margin: auto;
      padding: 25px;
      background: #fff;
      border: 3px solid #000;
      border-radius: 8px;
      position: relative;
    }

    /* Header */
    .or-cr-header {
      text-align: center;
      margin-bottom: 20px;
    }
    .or-cr-header h2 {
      font-weight: bold;
      text-transform: uppercase;
      margin-bottom: 4px;
    }
    .or-cr-header p {
      font-size: 13px;
      margin: 0;
    }

    /* Plate Number Badge */
    .plate-number-box {
      position: absolute;
      top: 20px;
      right: 20px;
      background: #000;
      color: #fff;
      padding: 8px 20px;
      font-size: 20px;
      font-weight: bold;
      border-radius: 5px;
      letter-spacing: 2px;
      text-align: center;
    }
    .plate-label {
      font-size: 10px;
      text-transform: uppercase;
      color: #ddd;
    }

    /* Section Styling */
    .section-title {
      font-weight: bold;
      text-transform: uppercase;
      margin-top: 20px;
      margin-bottom: 10px;
      padding: 6px;
      background: #e9ecef;
      border: 1px solid #ccc;
      font-size: 14px;
    }

    .or-cr-section {
      border: 1px solid #ccc;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 4px;
      background: #fafafa;
    }

    .or-cr-section .row {
      margin-bottom: 8px;
    }

    .label {
      font-weight: bold;
      font-size: 14px;
    }

    /* Footer */
    .or-cr-footer {
      text-align: center;
      margin-top: 25px;
      font-size: 12px;
      color: #666;
    }

    /* Print Styles */
    @media print {
      .btn-print, .btn-back {
        display: none;
      }
      body {
        background: #fff;
      }
      .or-cr-wrapper {
        border: none;
      }
    }
  </style>
</head>
<body class="p-4">

<div class="or-cr-wrapper">

  <!-- ✅ Plate Number Badge (Only show if motorcycle or e-bike) -->
  <?php if ($is_vehicle && !empty($ledger['plate_number'])): ?>
  <div class="plate-number-box">
    <?php echo htmlspecialchars($ledger['plate_number']); ?>
    <div class="plate-label">Plate Number</div>
  </div>
  <?php endif; ?>

  <!-- Header -->
  <div class="or-cr-header">
    <h2>Republic of the Philippines</h2>
    <p>Department of Transportation</p>
    <p>Starbike Management System</p>
    <p>Transaction #: <?php echo htmlspecialchars($ledger['checkout_id']); ?></p>
  </div>

  <!-- Customer Information -->
  <div class="section-title">Customer Information</div>
  <div class="or-cr-section">
    <div class="row">
      <div class="col-4 label">Customer Name:</div>
      <div class="col-8"><?php echo htmlspecialchars($ledger['customer_name']); ?></div>
    </div>
    <div class="row">
      <div class="col-4 label">Address:</div>
      <div class="col-8"><?php echo htmlspecialchars($ledger['address']); ?></div>
    </div>
    <div class="row">
      <div class="col-4 label">Contact Number:</div>
      <div class="col-8"><?php echo htmlspecialchars($ledger['contact_no']); ?></div>
    </div>
  </div>

  <!-- Vehicle Information -->
  <?php if ($is_vehicle): ?>
  <div class="section-title">Vehicle Information</div>
  <div class="or-cr-section">
    <div class="row">
      <div class="col-4 label">Model:</div>
      <div class="col-8"><?php echo htmlspecialchars($ledger['model']); ?></div>
    </div>
    <div class="row">
      <div class="col-4 label">Year:</div>
      <div class="col-8"><?php echo htmlspecialchars($ledger['year']); ?></div>
    </div>
    <div class="row">
      <div class="col-4 label">Plate Number:</div>
      <div class="col-8"><?php echo htmlspecialchars($ledger['plate_number']); ?></div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Financial Information -->
  <div class="section-title">Financial Information</div>
  <div class="or-cr-section">
    <div class="row">
      <div class="col-4 label">Monthly Installment:</div>
      <div class="col-8">₱<?php echo number_format($ledger['monthly_installment'], 2); ?></div>
    </div>
  </div>

  <!-- Status & Remarks -->
  <div class="section-title">Status & Remarks</div>
  <div class="or-cr-section">
    <div class="row">
      <div class="col-4 label">Status:</div>
      <div class="col-8"><?php echo htmlspecialchars($ledger['status']); ?></div>
    </div>
    <div class="row">
      <div class="col-4 label">Remarks:</div>
      <div class="col-8"><?php echo htmlspecialchars($ledger['remarks']); ?></div>
    </div>
  </div>

  <!-- Buttons -->
  <div class="mt-4 text-center">
    <button onclick="window.print()" class="btn btn-primary btn-print">Print</button>
    <a href="javascript:history.back()" class="btn btn-secondary btn-back">Back</a>
  </div>

</div>

</body>
</html>