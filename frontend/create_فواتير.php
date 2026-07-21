**create_فواتير.php**

<?php
// Session validation
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
require_once 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8">
        <h2 class="text-slate-900 font-bold text-lg mb-4">إضافة فاتورة جديدة</h2>
        <form id="create-fatura-form" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="client_name" class="text-slate-900 font-bold">اسم العميل:</label>
                    <input type="text" id="client_name" name="client_name" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label for="invoice_date" class="text-slate-900 font-bold">تاريخ الفاتورة:</label>
                    <input type="date" id="invoice_date" name="invoice_date" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="invoice_number" class="text-slate-900 font-bold">رقم الفاتورة:</label>
                    <input type="text" id="invoice_number" name="invoice_number" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label for="total_amount" class="text-slate-900 font-bold">المبلغ الإجمالي:</label>
                    <input type="number" id="total_amount" name="total_amount" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">حفظ</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-fatura-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/فواتير.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_فواتير.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once 'footer.php';
?>


**Note:** This code assumes that you have jQuery and Bootstrap CSS included in your project. You may need to adjust the CSS classes and JavaScript code to match your specific Tailwind UI configuration. Additionally, you should replace the `../backend/فواتير.php` URL with the actual URL of your backend script that handles the form submission.