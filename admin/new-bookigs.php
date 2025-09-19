<?php 
session_start();
// error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['aid']) == 0) { 
    header('location:index.php');
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Bookings | Bali Storage 24 Hours</title>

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
        thead {
            background-color: #374151;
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
                    New Bookings
                </h2>

                <!-- Tabel Data -->
                <div class="w-full overflow-hidden rounded-lg shadow-xs">
                    <div class="w-full overflow-x-auto">
                        <table class="w-full whitespace-no-wrap">
                            <thead>
                                <tr class="text-xs font-semibold tracking-wide text-left text-gray-400 uppercase border-b border-gray-700">
                                    <th class="px-4 py-3">#</th>
                                    <th class="px-4 py-3">Booking No</th>
                                    <th class="px-4 py-3">Name</th>
                                    <th class="px-4 py-3">Mobile No</th>
                                    <th class="px-4 py-3">No. Bag</th>
                                    <th class="px-4 py-3">Booking Date/Time</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-gray-800 divide-y divide-gray-700">
                                <?php 
                                $query = mysqli_query($con, "SELECT * FROM tblbookings WHERE (BookingStatus IS NULL OR BookingStatus='')");
                                $cnt = 1;
                                while($result = mysqli_fetch_array($query)) {
                                ?>
                                <tr class="text-gray-400">
                                    <td class="px-4 py-3 text-sm"><?php echo $cnt;?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo htmlentities($result['BookingNumber']); ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo htmlentities($result['FullName']); ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo htmlentities($result['PhoneNumber']); ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo htmlentities($result['NumnerofPeople']); ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo htmlentities($result['BookingDateFrom']); ?> / <?php echo htmlentities($result['BookingTime']); ?></td>
                                    <td class="px-4 py-3 text-xs">
                                        <span class="px-2 py-1 font-semibold leading-tight text-yellow-700 bg-yellow-100 rounded-full dark:bg-yellow-700 dark:text-yellow-100">
                                            Not Processed Yet
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="booking-details.php?bid=<?php echo $result['ID'];?>" title="View Details" class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-amber-600 border border-transparent rounded-md active:bg-amber-600 hover:bg-amber-700 focus:outline-none focus:shadow-outline-amber">
                                            View
                                        </a>
                                    </td>
                                </tr>
                                <?php $cnt++; } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
        <?php include_once('includes/footer.php');?>
    </div>
</body>
</html>
<?php } ?>
