<?php 
session_start();
error_reporting(0);
// Database Connection
include('includes/config.php');

// Validating Session
if(strlen($_SESSION['aid']) == 0) { 
    header('location:index.php');
} else {
    // Setel zona waktu ke Waktu Indonesia Tengah (WITA)
    date_default_timezone_set('Asia/Makassar');

    // Ambil jumlah total pengunjung
    $total_visitors_query = mysqli_query($con, "SELECT COUNT(ID) AS total_visitors FROM tblvisitors");
    $total_visitors_result = mysqli_fetch_assoc($total_visitors_query);
    $total_visitors = $total_visitors_result['total_visitors'];

    // Ambil jumlah pengunjung hari ini
    $today_visitors_query = mysqli_query($con, "SELECT COUNT(ID) AS today_visitors FROM tblvisitors WHERE VisitDate = CURDATE()");
    $today_visitors_result = mysqli_fetch_assoc($today_visitors_query);
    $today_visitors = $today_visitors_result['today_visitors'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Bali Storage 24 Hours</title>

    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #111827;
            color: #F9FAFB;
        }
        .stat-card {
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.2), 0 4px 6px -2px rgba(245, 158, 11, 0.1);
        }
        .quick-action-btn {
            transition: background-color 0.3s, transform 0.3s;
        }
        .quick-action-btn:hover {
            transform: translateY(-3px);
        }
    </style>
</head>
<body class="flex h-screen">

    <?php include_once('includes/sidebar.php');?>

    <div class="flex flex-col flex-1 w-full">
        <?php include_once('includes/navbar.php');?>

        <main class="h-full pb-16 overflow-y-auto">
            <div class="container grid px-6 mx-auto">
                
                <div class="my-6">
                    <h2 class="text-2xl font-semibold text-gray-200">
                        Dashboard
                    </h2>
                    <p class="text-gray-400">Selamat datang kembali! Hari ini, <?php echo date('l, d F Y'); ?>.</p>
                </div>

                <div class="grid gap-6 mb-8 md:grid-cols-2 lg:grid-cols-4">

                    <div class="stat-card p-6 bg-gray-800 rounded-lg shadow-md">
                        <div class="flex items-center">
                            <div class="p-3 mr-4 text-green-500 bg-gray-700 rounded-full">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                            <div>
                                <p class="mb-1 text-sm font-medium text-gray-400">
                                    Total Visitors
                                </p>
                                <p class="text-2xl font-bold text-gray-200">
                                    <?php echo $total_visitors; ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card p-6 bg-gray-800 rounded-lg shadow-md">
                        <div class="flex items-center">
                            <div class="p-3 mr-4 text-blue-500 bg-gray-700 rounded-full">
                                <i class="fas fa-chart-line fa-2x"></i>
                            </div>
                            <div>
                                <p class="mb-1 text-sm font-medium text-gray-400">
                                    Today's Visitors
                                </p>
                                <p class="text-2xl font-bold text-gray-200">
                                    <?php echo $today_visitors; ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <?php if($_SESSION['utype'] == 1): ?>
                    <div class="stat-card p-6 bg-gray-800 rounded-lg shadow-md">
                        <div class="flex items-center">
                            <div class="p-3 mr-4 text-teal-500 bg-gray-700 rounded-full">
                                <i class="fas fa-user-shield fa-2x"></i>
                            </div>
                            <div>
                                <?php 
                                $query_subadmin = mysqli_query($con, "SELECT id FROM tbladmin WHERE UserType=0");
                                $subadmincount = mysqli_num_rows($query_subadmin);
                                ?>
                                <p class="mb-1 text-sm font-medium text-gray-400">
                                    Sub Admins
                                </p>
                                <p class="text-2xl font-bold text-gray-200">
                                    <?php echo $subadmincount; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="stat-card p-6 bg-gray-800 rounded-lg shadow-md">
                         <a href="manage-testimonials.php" class="block">
                            <div class="flex items-center">
                                <div class="p-3 mr-4 text-blue-500 bg-gray-700 rounded-full">
                                    <i class="fas fa-comments fa-2x"></i>
                                </div>
                                <div>
                                    <?php 
                                    $query_testimonials = mysqli_query($con, "SELECT ID FROM tblboat");
                                    $totaltestimonials = mysqli_num_rows($query_testimonials);
                                    ?>
                                    <p class="mb-1 text-sm font-medium text-gray-400">
                                        Total Testimonials
                                    </p>
                                    <p class="text-2xl font-bold text-gray-200">
                                        <?php echo $totaltestimonials; ?>
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    </div>

                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-200 mb-4">Aksi Cepat</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <a href="add-testimonial.php" class="quick-action-btn flex items-center p-6 bg-gray-800 rounded-lg shadow-md hover:bg-gray-700">
                            <div class="p-3 mr-4 bg-yellow-500 text-white rounded-full">
                                <i class="fas fa-plus"></i>
                            </div>
                            <div>
                                <p class="text-lg font-semibold text-gray-200">Tambah Testimonial</p>
                                <p class="text-sm text-gray-400">Buat testimoni pelanggan baru.</p>
                            </div>
                        </a>
                    </div>
                </div>

            </div>
        </main>
        <?php include_once('includes/footer.php');?>
    </div>
</body>
</html>
<?php } ?>