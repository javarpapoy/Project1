<?php 
session_start();
error_reporting(0);
include('includes/config.php');

// Validating Session
if(strlen($_SESSION['aid']) == 0) { 
    header('location:index.php');
} else {
    $message = '';
    $testimonial_id = intval($_GET['tid']);

    // Proses UPDATE data saat formulir disubmit
    if(isset($_POST['update'])){
        // Getting Post Values  
        $customer_name = $_POST['customerName'];
        $city = $_POST['city'];
        $comment = $_POST['description'];

        // Periksa apakah ada gambar baru yang diunggah
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $image = $_FILES['image']['name'];
            $extension = pathinfo($image, PATHINFO_EXTENSION);
            $allowed_extensions = array("jpg", "jpeg", "png", "gif");

            if(!in_array(strtolower($extension), $allowed_extensions)) {
                $message = '<div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800" role="alert">Invalid image format. Only jpg, jpeg, png, gif allowed.</div>';
            } else {
                $imgnewfile = md5($image) . time() . '.' . $extension;
                move_uploaded_file($_FILES["image"]["tmp_name"], "images/" . $imgnewfile);
                
                // Gunakan query UPDATE dengan gambar baru
                $stmt = $con->prepare("UPDATE tblboat SET BoatName=?, Image=?, Destination=?, Description=? WHERE ID=?");
                $stmt->bind_param("ssssi", $customer_name, $imgnewfile, $city, $comment, $testimonial_id);
            }
        } else {
            // Jika tidak ada gambar baru, gunakan query UPDATE tanpa mengubah gambar
            $stmt = $con->prepare("UPDATE tblboat SET BoatName=?, Destination=?, Description=? WHERE ID=?");
            $stmt->bind_param("sssi", $customer_name, $city, $comment, $testimonial_id);
        }
        
        // Jalankan query jika prepared statement berhasil dibuat
        if (isset($stmt)) {
            if($stmt->execute()) {
                $_SESSION['message'] = '<div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-200 dark:text-green-800" role="alert">Testimonial updated successfully.</div>';
                header('location: manage-testimonials.php'); // Redirect ke halaman manage
                exit();
            } else {
                $message = '<div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800" role="alert">Something went wrong. Please try again.</div>';
            }
            $stmt->close();
        }
    }

    // Ambil data testimoni yang akan diedit untuk mengisi formulir
    $query = $con->prepare("SELECT * FROM tblboat WHERE ID=?");
    $query->bind_param("i", $testimonial_id);
    $query->execute();
    $result_set = $query->get_result();
    $testimonial = $result_set->fetch_assoc();
    $query->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Testimonial | Bali Storage 24 Hours</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #111827; color: #F9FAFB; }
        .form-input { background-color: #374151; border: 1px solid #4B5563; }
        .form-input:focus { ring-2 ring-yellow-500 border-yellow-500; }
    </style>
</head>
<body class="flex h-screen">

    <?php include_once('includes/sidebar.php');?>

    <div class="flex flex-col flex-1 w-full">
        <?php include_once('includes/navbar.php');?>

        <main class="h-full pb-16 overflow-y-auto">
            <div class="container grid px-6 mx-auto">
                <h2 class="my-6 text-2xl font-semibold text-gray-200">
                    Edit Testimonial
                </h2>
                <div class="px-4 py-3 mb-8 bg-gray-800 rounded-lg shadow-md">
                    <?php if($message) { echo $message; } ?>

                    <form method="post" enctype="multipart/form-data">
                        <label class="block text-sm">
                            <span class="text-gray-400">Customer Name</span>
                            <input type="text" name="customerName" value="<?php echo htmlentities($testimonial['BoatName']); ?>" class="block w-full mt-1 text-sm text-white bg-gray-700 border-gray-600 focus:border-amber-400 focus:ring-amber-400 rounded-md p-2" required>
                        </label>
                        
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-400">City</span>
                            <input type="text" name="city" value="<?php echo htmlentities($testimonial['Destination']); ?>" class="block w-full mt-1 text-sm text-white bg-gray-700 border-gray-600 focus:border-amber-400 focus:ring-amber-400 rounded-md p-2" required>
                        </label>

                        <div class="block mt-4 text-sm">
                            <span class="text-gray-400">Current Image</span>
                            <div class="mt-1">
                                <img src="images/<?php echo htmlentities($testimonial['Image']);?>" alt="Current Image" class="w-32 h-32 object-cover rounded-md">
                            </div>
                        </div>
                        
                        <label class="block mt-4 text-sm">
                            <span class="text-gray-400">New Image (Optional)</span>
                            <input type="file" name="image" class="block w-full mt-1 text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                        </label>

                        <label class="block mt-4 text-sm">
                            <span class="text-gray-400">Comment</span>
                            <textarea name="description" class="block w-full mt-1 text-sm text-white bg-gray-700 border-gray-600 focus:border-amber-400 focus:ring-amber-400 rounded-md p-2" rows="3" required><?php echo htmlentities($testimonial['Description']); ?></textarea>
                        </label>

                        <div class="mt-6">
                            <button type="submit" name="update" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-amber-600 border border-transparent rounded-lg active:bg-amber-600 hover:bg-amber-700 focus:outline-none focus:shadow-outline-amber">
                                Update Testimonial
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