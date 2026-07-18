**create_payments.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-12">
        <h2 class="text-slate-900 font-bold text-lg mb-4">Create Payment</h2>
        <form id="create-payment-form">
            <div class="mb-4">
                <label for="payment_date" class="block text-slate-900 text-sm font-bold mb-2">Payment Date:</label>
                <input type="date" id="payment_date" name="payment_date" class="block w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label for="amount" class="block text-slate-900 text-sm font-bold mb-2">Amount:</label>
                <input type="number" id="amount" name="amount" class="block w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label for="payment_method" class="block text-slate-900 text-sm font-bold mb-2">Payment Method:</label>
                <select id="payment_method" name="payment_method" class="block w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Select Payment Method</option>
                    <option value="Credit Card">Credit Card</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Cash">Cash</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="description" class="block text-slate-900 text-sm font-bold mb-2">Description:</label>
                <textarea id="description" name="description" class="block w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Create Payment</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-payment-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/payments.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_payments.php';
                    } else {
                        alert('Error creating payment: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**payments.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['payment_date']) && isset($_POST['amount']) && isset($_POST['payment_method']) && isset($_POST['description'])) {
    // Prepare SQL query
    $sql = "INSERT INTO payments (payment_date, amount, payment_method, description) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $_POST['payment_date'], $_POST['amount'], $_POST['payment_method'], $_POST['description']);
    // Execute query
    if ($stmt->execute()) {
        echo 'success';
    } else {
        echo 'Error creating payment: ' . $stmt->error;
    }
    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>


**Note:** This code assumes you have a `db.php` file that includes your database connection settings and a `header.php` and `footer.php` file that includes your HTML header and footer respectively. You will need to modify the code to fit your specific needs.