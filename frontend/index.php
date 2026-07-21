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
    <title>تطبيق إدارة أعمال صغيرة</title>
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
    <div class="flex justify-between items-center p-4">
        <h1 class="text-3xl font-bold">تطبيق إدارة أعمال صغيرة</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism w-1/2 p-4">
            <h2 class="text-2xl font-bold">مرحباً <?= $_SESSION['username'] ?></h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4">
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold">إحصائيات</h3>
                    <div id="stats"></div>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold">روابط سريعة</h3>
                    <ul class="list-none p-4">
                        <li class="py-2"><a href="#" class="text-white hover:text-indigo-500">عملاء</a></li>
                        <li class="py-2"><a href="#" class="text-white hover:text-indigo-500">فواتير</a></li>
                        <li class="py-2"><a href="#" class="text-white hover:text-indigo-500">دفعات</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                const statsElement = document.getElementById('stats');
                statsElement.innerHTML = `
                    <p>عدد العملاء: ${data.customers}</p>
                    <p>عدد الفواتير: ${data.invoices}</p>
                    <p>عدد الدفعات: ${data.payments}</p>
                `;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and fetches stats dynamically via a JavaScript API call to `api/stats.php`. The `api/stats.php` file should return a JSON object with the stats data. 

Please note that you need to replace `api/stats.php` with the actual URL of your API endpoint. 

Also, you need to create a `logout.php` file to handle the logout functionality. 

This code assumes that you have already set up a login system and are storing the username in the session. 

Please adjust the code according to your project's requirements.