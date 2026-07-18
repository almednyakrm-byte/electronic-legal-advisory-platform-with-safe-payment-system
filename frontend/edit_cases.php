**edit_cases.php**

<?php
session_start();

// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get case ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$existingRecord = json_decode(file_get_contents('../backend/cases.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Case</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-slate-900 text-lg font-bold mb-4">Edit Case</h2>
        <form id="edit-case-form">
            <div class="mb-4">
                <label for="title" class="text-slate-900">Title:</label>
                <input type="text" id="title" name="title" class="w-full p-2 mb-2 text-slate-900 border border-slate-300 rounded-md" value="<?= $existingRecord['title'] ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="text-slate-900">Description:</label>
                <textarea id="description" name="description" class="w-full p-2 mb-2 text-slate-900 border border-slate-300 rounded-md"><?= $existingRecord['description'] ?></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Save Changes</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-case-form').submit(function(e) {
                e.preventDefault();

                var formData = $(this).serialize();
                var id = '<?= $id ?>';

                $.ajax({
                    type: 'PUT',
                    url: '../backend/cases.php',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_<?= $_SESSION['mod_slug'] ?>.php';
                        } else {
                            alert('Error updating case');
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Error updating case: ' + error);
                    }
                });
            });
        });
    </script>
</body>
</html>


**cases.php (backend)**

<?php
// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get case ID from URL
$id = $_GET['id'];

// Fetch existing record details from database
// Replace with your actual database query
$existingRecord = [
    'id' => $id,
    'title' => 'Case Title',
    'description' => 'Case Description'
];

// Return JSON response
header('Content-Type: application/json');
echo json_encode($existingRecord);
exit;
?>


**Note:** This code assumes you have a `cases.php` file in the `backend` directory that handles the PUT request and updates the case record in the database. You'll need to replace the `cases.php` file with your actual backend code. Additionally, this code uses a simple JSON response from the `cases.php` file; you may want to use a more robust API response format depending on your application's requirements.