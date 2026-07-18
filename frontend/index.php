<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إلكترونية للاستشارات القانونية مع نظام دفع آمن</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">منصة إلكترونية للاستشارات القانونية مع نظام دفع آمن</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
        </div>
        <div class="glassmorphism bg-slate-900 p-4 rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold mb-2">مرحباً <?= $_SESSION['username'] ?></h2>
            <p>استمتع باستخدام منصة الاستشارات القانونية مع نظام دفع آمن</p>
        </div>
        <div class="glassmorphism bg-slate-900 p-4 rounded-lg shadow-lg mt-4">
            <h2 class="text-2xl font-bold mb-2">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-slate-800 p-4 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold mb-2">عدد المحامين</h3>
                    <p id="lawyers-count"></p>
                </div>
                <div class="bg-slate-800 p-4 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold mb-2">عدد الحالات</h3>
                    <p id="cases-count"></p>
                </div>
                <div class="bg-slate-800 p-4 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold mb-2">إجمالي الدفع</h3>
                    <p id="payments-total"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism bg-slate-900 p-4 rounded-lg shadow-lg mt-4">
            <h2 class="text-2xl font-bold mb-2">روابط سريعة</h2>
            <ul class="list-none p-0 m-0">
                <li class="mb-2">
                    <a href="lawyers.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة المحامين</a>
                </li>
                <li class="mb-2">
                    <a href="cases.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة الحالات</a>
                </li>
                <li class="mb-2">
                    <a href="payments.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة الدفع</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('lawyers-count').innerHTML = data.lawyersCount;
                document.getElementById('cases-count').innerHTML = data.casesCount;
                document.getElementById('payments-total').innerHTML = data.paymentsTotal;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a backend API set up to fetch the stats data. You'll need to replace `/api/stats` with the actual URL of your API endpoint.

Also, make sure to update the `logout.php` file to handle the logout functionality.

Note: This code uses Tailwind CSS for styling, so make sure to include the necessary CSS file in your project.