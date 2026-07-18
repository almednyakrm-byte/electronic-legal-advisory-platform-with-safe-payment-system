**edit_payments.php**

<?php
session_start();

// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get payment ID from URL
$id = $_GET['id'];

// Fetch payment details via AJAX
$paymentDetails = json_decode(file_get_contents('../backend/payments.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Edit Payment</h2>
        <form id="edit-payment-form">
            <div class="mb-4">
                <label for="payment_date" class="block text-sm font-medium text-slate-700">Payment Date:</label>
                <input type="date" id="payment_date" name="payment_date" class="block w-full p-2 pl-10 text-sm text-gray-700 rounded-md" value="<?= $paymentDetails['payment_date'] ?>">
            </div>
            <div class="mb-4">
                <label for="amount" class="block text-sm font-medium text-slate-700">Amount:</label>
                <input type="number" id="amount" name="amount" class="block w-full p-2 pl-10 text-sm text-gray-700 rounded-md" value="<?= $paymentDetails['amount'] ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-slate-700">Description:</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-gray-700 rounded-md" rows="4"><?= $paymentDetails['description'] ?></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md">Update Payment</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Fetch payment details via AJAX
            $.ajax({
                type: 'GET',
                url: '../backend/payments.php?id=' + <?= $id ?>,
                dataType: 'json',
                success: function(data) {
                    $('#payment_date').val(data.payment_date);
                    $('#amount').val(data.amount);
                    $('#description').val(data.description);
                }
            });

            // Submit form via AJAX
            $('#edit-payment-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/payments.php',
                    data: formData,
                    dataType: 'json',
                    success: function(data) {
                        if (data.success) {
                            window.location.href = 'list_payments.php';
                        } else {
                            alert(data.message);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/payments.php**

<?php
// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get payment ID from URL
$id = $_GET['id'];

// Fetch payment details from database
$paymentDetails = array();
$paymentDetails['payment_date'] = '2022-01-01'; // Replace with actual database query
$paymentDetails['amount'] = 100.00; // Replace with actual database query
$paymentDetails['description'] = 'Test payment'; // Replace with actual database query

// Return payment details as JSON
header('Content-Type: application/json');
echo json_encode($paymentDetails);


**backend/payments.php (PUT request handler)**

<?php
// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get payment ID from URL
$id = $_GET['id'];

// Update payment details in database
// Replace with actual database query
$updated = true;

// Return success message as JSON
header('Content-Type: application/json');
echo json_encode(array('success' => $updated));