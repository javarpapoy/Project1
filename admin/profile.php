<?php 
session_start();
error_reporting(0);
// Database Connection
include('includes/config.php');

// Validating Session
if(strlen($_SESSION['aid']) == 0) { 
    header('location:index.php');
} else {
    $message = ''; // Variabel untuk menyimpan pesan notifikasi
    $adminid = intval($_SESSION['aid']);

    // Code for Update Admin Details
    if(isset($_POST['update'])) {
        $fname = $_POST['fullname'];
        $email = $_POST['emailid'];
        $mobileno = $_POST['mobilenumber'];

        // Prepared statement to prevent SQL injection
        $stmt = $con->prepare("UPDATE tbladmin SET AdminName=?, MobileNumber=?, Email=? WHERE ID=?");
        $stmt->bind_param("sssi", $fname, $mobileno, $email, $adminid);
        
        if($stmt->execute()) {
            $message = '<div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-200 dark:text-green-800" role="alert">Profile details updated successfully.</div>';
        } else {
            $message = '<div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800" role="alert">Something went wrong. Please try again.</div>';
        }
        $stmt->close();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile | Bali Storage 24 Hours</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #111827;
            color: #F9FAFB;
        }
        .form-input {
            background-color: #374151;
            border: 1px solid #4B5563;
        }
        .form-input:focus {
            ring-2 ring-yellow-500 border-yellow-500;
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
                    My Profile
                </h2>

                <!-- Display message -->
                <?php if($message) { echo $message; } ?>

                <?php 
                // Fetch admin details
                $stmt = $con->prepare("SELECT * FROM tbladmin WHERE ID=?");
                $stmt->bind_param("i", $adminid);
                $stmt->execute();
                $result_set = $stmt->get_result();
                $result = $result_set->fetch_assoc();
                $stmt->close();
                ?>

                <div class="px-4 py-3 mb-8 bg-gray-800 rounded-lg shadow-md">
                    <form method="post">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Username -->
                            <div>
                                <label for="sadminusername" class="block text-sm font-medium text-gray-300">Username (for login)</label>
                                <input type="text" name="sadminusername" id="sadminusername" class="block w-full mt-1 text-sm text-gray-300 border-gray-600 rounded-md shadow-sm form-input bg-gray-700" value="<?php echo htmlentities($result['AdminuserName']);?>" readonly>
                            </div>

                            <!-- Full Name -->
                            <div>
                                <label for="fullname" class="block text-sm font-medium text-gray-300">Full Name</label>
                                <input type="text" class="block w-full mt-1 text-sm text-gray-300 border-gray-600 rounded-md shadow-sm form-input focus:border-yellow-400 focus:ring focus:ring-yellow-300 focus:ring-opacity-50" id="fullname" name="fullname" value="<?php echo htmlentities($result['AdminName']);?>" required>
                            </div>

                            <!-- Email Address -->
                            <div>
                                <label for="emailid" class="block text-sm font-medium text-gray-300">Email Address</label>
                                <input type="email" class="block w-full mt-1 text-sm text-gray-300 border-gray-600 rounded-md shadow-sm form-input focus:border-yellow-400 focus:ring focus:ring-yellow-300 focus:ring-opacity-50" id="emailid" name="emailid" value="<?php echo htmlentities($result['Email']);?>" required>
                            </div>
                            
                            <!-- Mobile Number -->
                            <div>
                                <label for="mobilenumber" class="block text-sm font-medium text-gray-300">Mobile Number</label>
                                <input type="text" class="block w-full mt-1 text-sm text-gray-300 border-gray-600 rounded-md shadow-sm form-input focus:border-yellow-400 focus:ring focus:ring-yellow-300 focus:ring-opacity-50" id="mobilenumber" name="mobilenumber" pattern="[0-9]{10,15}" title="10 to 15 numeric characters only" maxlength="15" value="<?php echo htmlentities($result['MobileNumber']);?>" required>
                            </div>

                            <!-- Registration Date -->
                            <div>
                                <label for="regdate" class="block text-sm font-medium text-gray-300">Registration Date</label>
                                <input type="text" class="block w-full mt-1 text-sm text-gray-300 border-gray-600 rounded-md shadow-sm form-input bg-gray-700" id="regdate" name="regdate" value="<?php echo htmlentities($result['AdminRegdate']);?>" readonly>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-6">
                            <button type="submit" name="update" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-yellow-500 border border-transparent rounded-lg active:bg-yellow-600 hover:bg-yellow-600 focus:outline-none focus:shadow-outline-yellow">
                                Update Profile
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
