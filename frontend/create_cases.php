**create_cases.php**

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
include 'nav.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8 2xl:p-8">
        <h2 class="text-slate-900 font-bold text-lg mb-4">Create New Case</h2>
        <form id="create-case-form">
            <div class="mb-4">
                <label for="case_title" class="text-slate-900 font-bold text-sm mb-2">Case Title:</label>
                <input type="text" id="case_title" name="case_title" class="w-full p-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="case_description" class="text-slate-900 font-bold text-sm mb-2">Case Description:</label>
                <textarea id="case_description" name="case_description" class="w-full p-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required></textarea>
            </div>
            <div class="mb-4">
                <label for="case_status" class="text-slate-900 font-bold text-sm mb-2">Case Status:</label>
                <select id="case_status" name="case_status" class="w-full p-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                    <option value="">Select Status</option>
                    <option value="Open">Open</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Closed">Closed</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="case_priority" class="text-slate-900 font-bold text-sm mb-2">Case Priority:</label>
                <select id="case_priority" name="case_priority" class="w-full p-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                    <option value="">Select Priority</option>
                    <option value="Low">Low</option>
                    <option value="Medium">Medium</option>
                    <option value="High">High</option>
                </select>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Create Case</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-case-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/cases.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_cases.php';
                    } else {
                        alert('Error creating case');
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


**Note:** This code assumes you have jQuery and a backend PHP script (`cases.php`) set up to handle the form submission. The `cases.php` script should return a string indicating success or failure.