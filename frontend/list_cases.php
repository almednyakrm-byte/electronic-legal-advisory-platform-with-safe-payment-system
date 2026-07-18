**list_cases.php**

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
    <title>Case Management</title>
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
<body class="bg-slate-900 text-indigo-500">
    <div class="container mx-auto p-4">
        <header class="flex justify-between items-center mb-4">
            <a href="index.php" class="text-lg font-bold">Case Management</a>
            <div class="flex items-center">
                <p class="mr-2">Welcome, <?php echo $_SESSION['username']; ?></p>
                <a href="logout.php" class="text-red-500 hover:text-red-700">Logout</a>
            </div>
        </header>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold">Case List</h2>
            <a href="create_cases.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
        </div>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" placeholder="Search...">
            <button id="search-btn" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Search</button>
        </div>
        <table class="w-full table-auto">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="cases-list">
                <!-- List of cases will be populated here -->
            </tbody>
        </table>
    </div>

    <script>
        // Get search input and button
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');

        // Get cases list table body
        const casesList = document.getElementById('cases-list');

        // Fetch cases list on page load
        fetch('../backend/cases.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(caseItem => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${caseItem.id}</td>
                        <td class="px-4 py-2">${caseItem.name}</td>
                        <td class="px-4 py-2">
                            <a href="edit_cases.php?id=${caseItem.id}" class="text-blue-500 hover:text-blue-700">Edit</a>
                            <button class="text-red-500 hover:text-red-700 ml-2" onclick="deleteCase(${caseItem.id})">Delete</button>
                        </td>
                    `;
                    casesList.appendChild(row);
                });
            })
            .catch(error => console.error(error));

        // Search functionality
        searchBtn.addEventListener('click', () => {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/cases.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(data => {
                        casesList.innerHTML = '';
                        data.forEach(caseItem => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${caseItem.id}</td>
                                <td class="px-4 py-2">${caseItem.name}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_cases.php?id=${caseItem.id}" class="text-blue-500 hover:text-blue-700">Edit</a>
                                    <button class="text-red-500 hover:text-red-700 ml-2" onclick="deleteCase(${caseItem.id})">Delete</button>
                                </td>
                            `;
                            casesList.appendChild(row);
                        });
                    })
                    .catch(error => console.error(error));
            } else {
                fetch('../backend/cases.php')
                    .then(response => response.json())
                    .then(data => {
                        casesList.innerHTML = '';
                        data.forEach(caseItem => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${caseItem.id}</td>
                                <td class="px-4 py-2">${caseItem.name}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_cases.php?id=${caseItem.id}" class="text-blue-500 hover:text-blue-700">Edit</a>
                                    <button class="text-red-500 hover:text-red-700 ml-2" onclick="deleteCase(${caseItem.id})">Delete</button>
                                </td>
                            `;
                            casesList.appendChild(row);
                        });
                    })
                    .catch(error => console.error(error));
            }
        });

        // Delete case functionality
        function deleteCase(id) {
            if (confirm('Are you sure you want to delete this case?')) {
                fetch('../backend/cases.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Case deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting case!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

**Note:** This code assumes that you have a `cases.php` file in the `../backend` directory that handles the GET and DELETE requests for the cases list. You will need to create this file and implement the necessary logic to retrieve and delete cases.