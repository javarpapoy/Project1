<?php
session_start();
include('includes/config.php');

// Check if the form is submitted
if (isset($_POST['login'])) {
    // Sanitize user input
    $uname = mysqli_real_escape_string($con, $_POST['username']);
    $Password = md5($_POST['inputpwd']);
    
    // Prepare and execute the query
    $query = mysqli_query($con, "SELECT ID, AdminuserName, UserType FROM tbladmin WHERE AdminuserName='$uname' AND Password='$Password'");
    $ret = mysqli_fetch_array($query);
    
    // Check if a user was found
    if ($ret > 0) {
        $_SESSION['aid'] = $ret['ID'];
        $_SESSION['uname'] = $ret['AdminuserName'];
        $_SESSION['utype'] = $ret['UserType'];
        // Redirect to the dashboard
        header('location: dashboard.php');
        exit(); // It's a good practice to exit after a header redirect
    } else {
        // Display an error message using a more modern approach
        $errorMessage = "Username atau Password salah. Silakan coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Bali Storage 24 Hours</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        /* Custom styles to match the Bali Storage 24 Hours theme */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #111827; /* Dark background */
        }
        
        .login-container {
            background-color: #1F2937; /* Darker card background */
            border: 1px solid #374151;
        }

        .form-input {
            background-color: #374151;
            border-color: #4B5563;
            color: #F9FAFB;
        }

        .form-input:focus {
            background-color: #4B5563;
            border-color: #F59E0B; /* Accent color on focus */
            box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.5);
            outline: none;
        }

        .form-input::placeholder {
            color: #9CA3AF;
        }

        .submit-btn {
            background-color: #F59E0B; /* Accent color (Orange) */
            color: #111827;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .submit-btn:hover {
            background-color: #D97706; /* Darker orange on hover */
            transform: translateY(-2px);
        }

        /* Custom error message style */
        .error-message {
            background-color: #4B0000;
            color: #FECACA;
            border: 1px solid #991B1B;
            padding: 0.75rem 1.25rem;
            border-radius: 0.5rem;
            text-align: center;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md p-8 space-y-8 rounded-xl login-container">
        
        <!-- Header -->
        <div class="text-center">
            <h1 class="text-3xl font-bold text-white">
                Admin Panel
            </h1>
            <p class="mt-2 text-sm text-gray-400">Bali Storage 24 Hours</p>
        </div>

        <!-- Display Error Message -->
        <?php if (!empty($errorMessage)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($errorMessage); ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form class="mt-8 space-y-6" method="POST" action="">
            <input type="hidden" name="remember" value="true">
            <div class="rounded-md shadow-sm -space-y-px">
                <!-- Username Field -->
                <div class="mb-4">
                    <label for="username" class="sr-only">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input id="username" name="username" type="text" autocomplete="username" required class="form-input relative block w-full px-3 py-3 pl-10 border rounded-md appearance-none focus:outline-none focus:ring-amber-500 focus:border-amber-500 focus:z-10 sm:text-sm" placeholder="Username">
                    </div>
                </div>
                <!-- Password Field -->
                <div>
                    <label for="inputpwd" class="sr-only">Password</label>
                     <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="inputpwd" name="inputpwd" type="password" autocomplete="current-password" required class="form-input relative block w-full px-3 py-3 pl-10 border rounded-md appearance-none focus:outline-none focus:ring-amber-500 focus:border-amber-500 focus:z-10 sm:text-sm" placeholder="Password">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" name="login" class="submit-btn group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-semibold rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 focus:ring-amber-500">
                    Sign In
                </button>
            </div>
        </form>

        <p class="mt-6 text-xs text-center text-gray-500">
            &copy; <?php echo date("Y"); ?> Bali Storage 24 Hours. All Rights Reserved.
        </p>
    </div>

</body>
</html>
