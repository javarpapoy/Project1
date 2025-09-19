<?php 
session_start();
include('includes/config.php');

// Validating Session
if(strlen($_SESSION['aid']) == 0) { 
    header('location:index.php'); 
} else {
    $message = ''; // Variabel untuk menyimpan pesan notifikasi

    if(isset($_POST['submit'])){
        // Getting Post Values  
        $customerName = $_POST['customerName'];
        $city = $_POST['city'];
        $comment = $_POST['description']; // Perbaikan: Ambil data dari input 'description'
        $addedby = $_SESSION['aid'];
        $image = $_FILES['image']['name'];

        // Handling the Image Upload
        $extension = substr($image, strlen($image) - 4, strlen($image));
        $allowed_extensions = array(".jpg","jpeg",".png",".gif");

        if(!in_array($extension, $allowed_extensions)) {
            $message = '<div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800" role="alert">Invalid format. Only jpg / jpeg / png / gif format allowed.</div>';
        } else {
            $imgnewfile = md5($image) . time() . $extension;
            move_uploaded_file($_FILES["image"]["tmp_name"], "images/" . $imgnewfile);

            // Perbaikan: Prepared statement untuk tabel dan kolom testimonial
            // Menggunakan tabel 'tblboat' dan menyesuaikan kolom
            $stmt = $con->prepare("INSERT INTO tblboat (BoatName, Image, Destination, Description, AddedBy) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi", $customerName, $imgnewfile, $city, $comment, $addedby);

            if($stmt->execute()) {
                $message = '<div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-200 dark:text-green-800" role="alert">Testimonial has been added successfully.</div>';
            } else {
                $message = '<div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800" role="alert">Something went wrong. Please try again.</div>';
            }
            $stmt->close();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Testimonial | Bali Storage 24 Hours</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #111827;
            color: #F9FAFB;
        }
    </style>
</head>
<body class="flex h-screen">
    <?php include_once('includes/sidebar.php');?>
    <div class="flex flex-col flex-1 w-full">
        <?php include_once('includes/navbar.php');?>
        <main class="h-full pb-16 overflow-y-auto">
            <div class="container grid px-6 mx-auto">
                <h2 class="my-6 text-2xl font-semibold text-gray-200">
                    Add Testimonial
                </h2>
                <div class="px-4 py-3 mb-8 bg-gray-800 rounded-lg shadow-md">
                    <?php if($message) { echo $message; } ?>
                    <form method="post" enctype="multipart/form-data">
                        <label class="block text-sm">
                            <span class="text-gray-400">Customer Name</span>
                            <input type="text" name="customerName" class="block w-full mt-1 text-sm text-white bg-gray-700 border-gray-600 focus:border-amber-400 focus:ring-amber-400 rounded-md p-2" placeholder="Enter Customer Name" required>
                        </label>
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-400">City</span>
                            <input type="text" name="city" class="block w-full mt-1 text-sm text-white bg-gray-700 border-gray-600 focus:border-amber-400 focus:ring-amber-400 rounded-md p-2" placeholder="Enter City" required>
                        </label>
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-400">Image</span>
                            <input type="file" name="image" class="block w-full mt-1 text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100" required>
                        </label>
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-400">Comment</span>
                            <textarea name="description" class="block w-full mt-1 text-sm text-white bg-gray-700 border-gray-600 focus:border-amber-400 focus:ring-amber-400 rounded-md p-2" rows="3" placeholder="Enter customer comment" required></textarea>
                        </label>
                        <div class="mt-6">
                            <button type="submit" name="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-amber-600 border border-transparent rounded-lg active:bg-amber-600 hover:bg-amber-700 focus:outline-none focus:shadow-outline-amber">
                                Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
        <?php include_once('includes/footer.php');?>
    </div>
</body>
</html>
<?php } ?>