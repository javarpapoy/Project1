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

    // Code for changing password
    if(isset($_POST['change'])) {
        $currentpassword = $_POST['currentpassword'];
        $newpassword = $_POST['newpassword'];
        $confirmpassword = $_POST['confirmpassword'];

        // Fetch the current password hash from the database
        $stmt = $con->prepare("SELECT Password FROM tbladmin WHERE ID=?");
        $stmt->bind_param("i", $adminid);
        $stmt->execute();
        $result_set = $stmt->get_result();
        $user = $result_set->fetch_assoc();
        $stmt->close();

        if ($user) {
            // Verify the current password
            if (password_verify($currentpassword, $user['Password'])) {
                // Check if new password and confirm password match
                if ($newpassword === $confirmpassword) {
                    // Hash the new password
                    $hashed_newpassword = password_hash($newpassword, PASSWORD_DEFAULT);

                    // Update the password in the database
                    $update_stmt = $con->prepare("UPDATE tbladmin SET Password=? WHERE ID=?");
                    $update_stmt->bind_param("si", $hashed_newpassword, $adminid);

                    if ($update_stmt->execute()) {
                        $message = '<div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-200 dark:text-green-800" role="alert">Password changed successfully.</div>';
                    } else {
                        $message = '<div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800" role="alert">Something went wrong. Please try again.</div>';
                    }
                    $update_stmt->close();
                } else {
                    $message = '<div class="p-4 mb-4 text-sm text-yellow-700 bg-yellow-100 rounded-lg dark:bg-yellow-200 dark:text-yellow-800" role="alert">New Password and Confirm Password do not match.</div>';
                }
            } else {
                $message = '<div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-200 dark:text-red-800" role="alert">Your current password is incorrect.</div>';
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Change Password | Bali Storage 24 Hours</title>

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
    <script>
    function checkpass() {
        if (document.changepassword.newpassword.value != document.changepassword.confirmpassword.value) {
            alert('New Password and Confirm Password do not match');
            document.changepassword.confirmpassword.focus();
            return false;
        }
        return true;
    }
    </script>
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
                    Change Password
                </h2>

                <!-- Display message -->
                <?php if($message) { echo $message; } ?>

                <div class="px-4 py-3 mb-8 bg-gray-800 rounded-lg shadow-md">
                    <form name="changepassword" method="post" onsubmit="return checkpass();">
                        <div class="grid grid-cols-1 gap-6">
                            <!-- Current Password -->
                            <div>
                                <label for="currentpassword" class="block text-sm font-medium text-gray-300">Current Password</label>
                                <input type="password" name="currentpassword" id="currentpassword" class="block w-full mt-1 text-sm text-gray-300 border-gray-600 rounded-md shadow-sm form-input focus:border-yellow-400 focus:ring focus:ring-yellow-300 focus:ring-opacity-50" required>
                            </div>

                            <!-- New Password -->
                            <div>
                                <label for="newpassword" class="block text-sm font-medium text-gray-300">New Password</label>
                                <input type="password" class="block w-full mt-1 text-sm text-gray-300 border-gray-600 rounded-md shadow-sm form-input focus:border-yellow-400 focus:ring focus:ring-yellow-300 focus:ring-opacity-50" id="newpassword" name="newpassword" required>
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="confirmpassword" class="block text-sm font-medium text-gray-300">Confirm New Password</label>
                                <input type="password" class="block w-full mt-1 text-sm text-gray-300 border-gray-600 rounded-md shadow-sm form-input focus:border-yellow-400 focus:ring focus:ring-yellow-300 focus:ring-opacity-50" id="confirmpassword" name="confirmpassword" required>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-6">
                            <button type="submit" name="change" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-yellow-500 border border-transparent rounded-lg active:bg-yellow-600 hover:bg-yellow-600 focus:outline-none focus:shadow-outline-yellow">
                                Change Password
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
