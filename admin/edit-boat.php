<?php 
session_start();
error_reporting(0);
// Database Connection
include('includes/config.php');

// Validating Session
if(strlen($_SESSION['aid']) == 0) { 
    header('location:index.php');
} else {
    $message = ''; // Variabel untuk pesan notifikasi
    $bid = intval($_GET['bid']); // ID dari data yang akan diedit

    // Code for updating data
    if(isset($_POST['submit'])) {
        // Getting Post Values
        $boatname = $_POST['boatname'];
        $destination = $_POST['destination'];
        $description = $_POST['description'];
        $new_image = $_FILES["image"]["name"];

        // Check if a new image is uploaded
        if($new_image != '') {
            $extension = substr($new_image, strlen($new_image) - 4, strlen($new_image));
            $boatimage = md5($new_image) . time() . $extension;
            move_uploaded_file($_FILES["image"]["tmp_name"], "images/" . $boatimage);

            // Prepared statement to update data including the image
            $stmt = $con->prepare("UPDATE tblboat SET BoatName=?, Destination=?, Description=?, Image=? WHERE ID=?");
            $stmt->bind_param("ssssi", $boatname, $destination, $description, $boatimage, $bid);
        } else {
            // Prepared statement to update data without changing the image
            $stmt = $con->prepare("UPDATE tblboat SET BoatName=?, Destination=?, Description=? WHERE ID=?");
            $stmt->bind_param("sssi", $boatname, $destination, $description, $bid);
        }
        
        if($stmt->execute()) {
            $message = '<div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">Customer detail updated successfully.</div>';
        } else {
            $message = '<div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">Something went wrong. Please try again.</div>';
        }
        $stmt->close();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Customer Data | Bali Storage 24 Hours</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #111827; color: #F9FAFB; }
        .form-input, .form-file {
            background-color: #1F2937;
            border-color: #4B5563;
            color: #F9FAFB;
        }
        .form-input:focus, .form-file:focus {
            border-color: #F59E0B;
            ring-color: #F59E0B;
        }
        /* Custom file input styles */
        input[type="file"]::file-selector-button {
            background-color: #374151;
            border: none;
            color: #F9FAFB;
            padding: 0.5rem 1rem;
            margin-right: 1rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        input[type="file"]::file-selector-button:hover {
            background-color: #4B5563;
        }
    </style>
</head>
<body class="flex h-screen">
    <!-- Sidebar -->
    <?php include_once('includes/sidebar.php');?>

    <div class="flex flex-col flex-1 w-full">
        <!-- Navbar -->
        <?php include_once('includes/navbar.php');?>

        <!-- Main Content -->
        <main class="h-full pb-16 overflow-y-auto">
            <div class="container grid px-6 mx-auto">
                <h2 class="my-6 text-2xl font-semibold text-gray-200">
                    Edit Customer Data
                </h2>
                
                <!-- Menampilkan pesan notifikasi -->
                <?php if($message) { echo $message; } ?>

                <?php 
                // Mengambil data yang akan diedit
                $stmt_select = $con->prepare("SELECT * FROM tblboat WHERE ID=?");
                $stmt_select->bind_param("i", $bid);
                $stmt_select->execute();
                $result_select = $stmt_select->get_result();
                if($result_select->num_rows > 0){
                    $result = $result_select->fetch_assoc();
                ?>
                <div class="px-4 py-3 mb-8 bg-gray-800 rounded-lg shadow-md">
                    <form method="post" enctype="multipart/form-data">
                        <!-- Customer Name -->
                        <div class="mb-4">
                            <label for="boatname" class="block text-sm font-medium text-gray-300">Customer Name</label>
                            <input type="text" id="boatname" name="boatname" value="<?php echo htmlentities($result['BoatName']); ?>" class="form-input block w-full mt-1 rounded-md shadow-sm focus:ring focus:ring-opacity-50" required>
                        </div>

                        <!-- Destination/City -->
                        <div class="mb-4">
                            <label for="destination" class="block text-sm font-medium text-gray-300">City</label>
                            <input type="text" id="destination" name="destination" value="<?php echo htmlentities($result['Destination']); ?>" class="form-input block w-full mt-1 rounded-md shadow-sm focus:ring focus:ring-opacity-50" required>
                        </div>
                        
                        <!-- Description/Comment -->
                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-300">Comment</label>
                            <textarea id="description" name="description" class="form-input block w-full mt-1 rounded-md shadow-sm focus:ring focus:ring-opacity-50" rows="3" required><?php echo htmlentities($result['Description']); ?></textarea>
                        </div>

                        <!-- Image Section -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300">Current Image</label>
                            <img src="images/<?php echo htmlentities($result['Image']); ?>" class="mt-2 h-32 w-32 object-cover rounded-md">
                            
                            <label for="image" class="block text-sm font-medium text-gray-300 mt-4">Change Image (Optional)</label>
                            <input type="file" id="image" name="image" class="form-file block w-full mt-1 rounded-md text-sm text-gray-400">
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" name="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-yellow-500 border border-transparent rounded-lg active:bg-yellow-600 hover:bg-yellow-600 focus:outline-none focus:shadow-outline-yellow">
                                Update Data
                            </button>
                        </div>
                    </form>
                </div>
                <?php } else { ?>
                    <div class="p-4 mb-4 text-sm text-yellow-700 bg-yellow-100 rounded-lg" role="alert">
                      Data not found.
                    </div>
                <?php } $stmt_select->close(); ?>
            </div>
        </main>
        <?php include_once('includes/footer.php');?>
    </div>
</body>
</html>
<?php } ?>

