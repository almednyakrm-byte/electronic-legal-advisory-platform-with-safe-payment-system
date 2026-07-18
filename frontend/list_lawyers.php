**list_lawyers.php**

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
    <title>Lawyers List</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-slate-900 {
            background-color: #1A1D23;
        }
        .text-indigo-500 {
            color: #6B7280;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div class="max-w-7xl mx-auto p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-indigo-500 hover:text-white">Back to Index</a>
            <div class="flex items-center">
                <p class="text-indigo-500 mr-2">Logged in as: <?php echo $_SESSION['username']; ?></p>
                <a href="logout.php" class="text-indigo-500 hover:text-white">Logout</a>
            </div>
        </nav>
        <div class="mt-4">
            <h2 class="text-indigo-500 text-lg">Lawyers List</h2>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_lawyers.php'">Add New Item</button>
            <div class="mt-4">
                <input type="search" id="search" class="block p-2 pl-10 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search...">
            </div>
            <table class="w-full mt-4">
                <thead>
                    <tr>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Email</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="lawyers-list">
                    <?php
                    // Fetch list records from backend
                    $url = '../backend/lawyers.php';
                    $response = file_get_contents($url);
                    $data = json_decode($response, true);
                    foreach ($data as $lawyer) {
                        ?>
                        <tr>
                            <td class="px-4 py-2"><?php echo $lawyer['name']; ?></td>
                            <td class="px-4 py-2"><?php echo $lawyer['email']; ?></td>
                            <td class="px-4 py-2">
                                <a href="edit_lawyers.php?id=<?php echo $lawyer['id']; ?>" class="text-indigo-500 hover:text-white">Edit</a>
                                <button class="text-red-500 hover:text-white" onclick="deleteLawyer(<?php echo $lawyer['id']; ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const lawyersList = document.getElementById('lawyers-list');

        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const lawyers = lawyersList.children;
            for (let i = 0; i < lawyers.length; i++) {
                const lawyer = lawyers[i];
                const name = lawyer.children[0].textContent.toLowerCase();
                const email = lawyer.children[1].textContent.toLowerCase();
                if (name.includes(searchValue) || email.includes(searchValue)) {
                    lawyer.style.display = 'table-row';
                } else {
                    lawyer.style.display = 'none';
                }
            }
        });

        // Delete lawyer via AJAX
        function deleteLawyer(id) {
            const url = '../backend/lawyers.php';
            const method = 'DELETE';
            const headers = {
                'Content-Type': 'application/json'
            };
            const body = JSON.stringify({ id: id });
            fetch(url, { method, headers, body })
                .then(response => response.json())
                .then(data => console.log(data))
                .catch(error => console.error(error));
        }
    </script>
</body>
</html>


**backend/lawyers.php**

<?php
// Fetch list records from database
$data = array();
// Replace with your database connection and query
// $conn = mysqli_connect('localhost', 'username', 'password', 'database');
// $query = "SELECT * FROM lawyers";
// $result = mysqli_query($conn, $query);
// while ($row = mysqli_fetch_assoc($result)) {
//     $data[] = $row;
// }
// mysqli_close($conn);

// Return JSON data
header('Content-Type: application/json');
echo json_encode($data);