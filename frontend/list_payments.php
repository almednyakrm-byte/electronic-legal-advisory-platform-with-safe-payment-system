**list_payments.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .bg-slate-900 {
            background-color: #1a1d23;
        }
        .text-indigo-500 {
            color: #6b7280;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div class="max-w-7xl mx-auto p-4">
        <nav class="bg-slate-900 p-4 flex justify-between items-center">
            <a href="index.php" class="text-indigo-500 hover:text-white">Back to Index</a>
            <div class="flex items-center">
                <span class="text-indigo-500">Welcome, <?php echo $_SESSION['username']; ?></span>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='logout.php'">Logout</button>
            </div>
        </nav>
        <div class="p-4">
            <h2 class="text-indigo-500 text-2xl mb-4">Payments</h2>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_payments.php'">Add New Item</button>
            <div class="flex justify-between items-center mb-4">
                <input type="search" id="search" class="bg-gray-200 border border-gray-200 text-gray-700 py-1 px-4 rounded w-full mr-4" placeholder="Search...">
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="searchPayments()">Search</button>
            </div>
            <table class="w-full border-collapse border border-gray-200">
                <thead>
                    <tr>
                        <th class="border border-gray-200 p-4">ID</th>
                        <th class="border border-gray-200 p-4">Name</th>
                        <th class="border border-gray-200 p-4">Amount</th>
                        <th class="border border-gray-200 p-4">Actions</th>
                    </tr>
                </thead>
                <tbody id="payments-table">
                    <!-- Table records will be populated here -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Search function
        function searchPayments() {
            const searchValue = document.getElementById('search').value;
            fetch('../backend/payments.php?search=' + searchValue)
                .then(response => response.json())
                .then(data => {
                    const tableBody = document.getElementById('payments-table');
                    tableBody.innerHTML = '';
                    data.forEach(payment => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-200 p-4">${payment.id}</td>
                            <td class="border border-gray-200 p-4">${payment.name}</td>
                            <td class="border border-gray-200 p-4">${payment.amount}</td>
                            <td class="border border-gray-200 p-4">
                                <a href="edit_payments.php?id=${payment.id}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mr-4">Edit</a>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deletePayment(${payment.id})">Delete</button>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                });
        }

        // Delete function
        function deletePayment(id) {
            if (confirm('Are you sure you want to delete this payment?')) {
                fetch('../backend/payments.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Payment deleted successfully!');
                        searchPayments();
                    } else {
                        alert('Error deleting payment!');
                    }
                });
            }
        }

        // Fetch payments on page load
        fetch('../backend/payments.php')
            .then(response => response.json())
            .then(data => {
                const tableBody = document.getElementById('payments-table');
                data.forEach(payment => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="border border-gray-200 p-4">${payment.id}</td>
                        <td class="border border-gray-200 p-4">${payment.name}</td>
                        <td class="border border-gray-200 p-4">${payment.amount}</td>
                        <td class="border border-gray-200 p-4">
                            <a href="edit_payments.php?id=${payment.id}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mr-4">Edit</a>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deletePayment(${payment.id})">Delete</button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            });
    </script>
</body>
</html>

**backend/payments.php**

<?php
// Database connection
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Search function
if (isset($_GET['search'])) {
    $searchValue = $_GET['search'];
    $query = "SELECT * FROM payments WHERE name LIKE '%$searchValue%'";
} else {
    $query = "SELECT * FROM payments";
}

// Fetch payments
$result = mysqli_query($conn, $query);
$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

// Delete payment
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM payments WHERE id = '$id'";
    mysqli_query($conn, $query);
    echo json_encode(array('success' => true));
} else {
    echo json_encode($data);
}

// Close database connection
mysqli_close($conn);
?>