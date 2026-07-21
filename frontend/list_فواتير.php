**list_فواتير.php**

<?php
// Session validation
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
    <title>فواتير</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1f2937;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: center;
        }
        .table th {
            background-color: #1f2937;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
        }
        .search-bar input {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar input:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">الرئيسية</a>
        <span class="text-white">مرحباً, <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php" class="text-white">تسجيل خروج</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">فواتير</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_فواتير.php'">إضافة جديد</button>
        <div class="flex justify-center mb-4">
            <input type="search" class="search-bar" id="search-input" placeholder="بحث...">
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>رقم الفاتورة</th>
                    <th>تاريخ الفاتورة</th>
                    <th>المبلغ</th>
                    <th>حالة الفاتورة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="records-table">
                <?php
                // Fetch records from backend
                $records = fetchRecords();
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td><?php echo $record['invoice_number']; ?></td>
                        <td><?php echo $record['invoice_date']; ?></td>
                        <td><?php echo $record['amount']; ?></td>
                        <td><?php echo $record['status']; ?></td>
                        <td>
                            <a href="edit_فواتير.php?id=<?php echo $record['id']; ?>" class="text-indigo-500 hover:text-indigo-700">تعديل</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(<?php echo $record['id']; ?>)">حذف</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function searchRecords() {
            const searchInput = document.getElementById('search-input');
            const searchValue = searchInput.value.trim();
            if (searchValue !== '') {
                fetchRecords(searchValue);
            } else {
                fetchRecords();
            }
        }

        function fetchRecords(searchValue = '') {
            const url = '../backend/فواتير.php';
            const params = new URLSearchParams({
                search: searchValue,
            });
            fetch(url + '?' + params.toString())
                .then(response => response.json())
                .then(data => {
                    const recordsTable = document.getElementById('records-table');
                    recordsTable.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${record.invoice_number}</td>
                            <td>${record.invoice_date}</td>
                            <td>${record.amount}</td>
                            <td>${record.status}</td>
                            <td>
                                <a href="edit_فواتير.php?id=${record.id}" class="text-indigo-500 hover:text-indigo-700">تعديل</a>
                                <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        recordsTable.appendChild(row);
                    });
                })
                .catch(error => console.error(error));
        }

        function deleteRecord(id) {
            if (confirm('هل تريد حذف الفاتورة؟')) {
                fetch(`../backend/فواتير.php?delete=${id}`, { method: 'DELETE' })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            fetchRecords();
                        } else {
                            alert('حدث خطأ أثناء الحذف');
                        }
                    })
                    .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

<?php
function fetchRecords($searchValue = '') {
    $url = '../backend/فواتير.php';
    $params = array(
        'search' => $searchValue,
    );
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}
?>


**backend/فواتير.php**

<?php
// Fetch records from database
$records = array();
$records[] = array(
    'id' => 1,
    'invoice_number' => 'INV001',
    'invoice_date' => '2022-01-01',
    'amount' => 100.00,
    'status' => 'مفعل',
);
$records[] = array(
    'id' => 2,
    'invoice_number' => 'INV002',
    'invoice_date' => '2022-01-15',
    'amount' => 200.00,
    'status' => 'مفعل',
);
$records[] = array(
    'id' => 3,
    'invoice_number' => 'INV003',
    'invoice_date' => '2022-02-01',
    'amount' => 300.00,
    'status' => 'مفعل',
);

// Search functionality
$searchValue = $_GET['search'] ?? '';
if ($searchValue !== '') {
    $records = array_filter($records, function ($record) use ($searchValue) {
        return strpos($record['invoice_number'], $searchValue) !== false || strpos($record['invoice_date'], $searchValue) !== false || strpos($record['amount'], $searchValue) !== false || strpos($record['status'], $searchValue) !== false;
    });
}

// Delete record
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $records = array_filter($records, function ($record) use ($id) {
        return $record['id'] !== $id;
    });
    echo json_encode(array('success' => true));
    exit;
}

// Output records
echo json_encode($records);
?>