**create_دفعات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $amount = trim($_POST['amount']);

    if (!empty($name) && !empty($description) && !empty($amount)) {
        // Insert data into database
        $query = "INSERT INTO دفعات (name, description, amount) VALUES ('$name', '$description', '$amount')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            // Redirect back to list page
            header('Location: list_دفعات.php');
            exit;
        } else {
            echo 'Error inserting data';
        }
    } else {
        echo 'Please fill in all fields';
    }
}

// Include header
require_once '../backend/header.php';

?>

<!-- Create new دفعات form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-slate-900 text-lg font-bold mb-4">Create New دفعات</h2>
    <form id="create-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-slate-900 text-sm font-bold mb-2">Name:</label>
            <input type="text" id="name" name="name" class="bg-gray-100 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-slate-900 text-sm font-bold mb-2">Description:</label>
            <textarea id="description" name="description" class="bg-gray-100 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" required></textarea>
        </div>
        <div class="mb-4">
            <label for="amount" class="block text-slate-900 text-sm font-bold mb-2">Amount:</label>
            <input type="number" id="amount" name="amount" class="bg-gray-100 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" required>
        </div>
        <button type="submit" name="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create دفعات</button>
    </form>
</div>

<!-- Include footer -->
<?php require_once '../backend/footer.php'; ?>

<script>
    // Submit form using AJAX
    document.getElementById('create-form').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('../backend/دفعات.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'list_دفعات.php';
            } else {
                console.error(data.error);
            }
        })
        .catch(error => console.error('Error:', error));
    });
</script>


**Note:** This code assumes that you have a `db.php` file that establishes a connection to your database, and a `header.php` and `footer.php` file that includes the necessary HTML for the page header and footer. You will need to modify the code to match your specific database schema and file structure. Additionally, this code uses the `mysqli` extension to interact with the database, which is deprecated in favor of `PDO` or `mysqli` with prepared statements. You should consider updating your code to use a more modern approach.