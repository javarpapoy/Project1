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

    // Code for deleting a testimonial entry
    if(isset($_GET['action']) && $_GET['action'] == 'delete') {
        $tid = intval($_GET['tid']);
        
        // Prepared statement to prevent SQL injection, targeting tblboat
        $stmt = $con->prepare("DELETE FROM tblboat WHERE ID=?");
        $stmt->bind_param("i", $tid);
        
        if($stmt->execute()) {
            $message = '<div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-200 dark:text-green-800" role="alert">Testimonial deleted successfully.</div>';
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
    <title>Manage Testimonials | Bali Storage 24 Hours</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #111827; color: #F9FAFB; }

        /* Custom styling for responsive table */
        @media (max-width: 640px) {
            .mobile-hide-on-sm {
                display: none;
            }
            .table-row-responsive {
                display: flex;
                flex-direction: column;
                padding: 1rem;
                border-bottom: 1px solid #374151; /* gray-700 */
            }
            .table-cell-responsive {
                display: flex;
                justify-content: space-between;
                align-items: center;
                width: 100%;
                padding: 0.5rem 0;
            }
            .table-cell-responsive .label {
                font-weight: 600;
                color: #9CA3AF; /* gray-400 */
                flex-basis: 35%;
            }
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
                    Manage Testimonials
                </h2>

                <?php if($message) { echo $message; } ?>

                <div class="w-full overflow-hidden rounded-lg shadow-xs hidden sm:block">
                    <div class="w-full overflow-x-auto">
                        <table class="w-full whitespace-no-wrap">
                            <thead>
                                <tr class="text-xs font-semibold tracking-wide text-left text-gray-400 uppercase border-b bg-gray-800 border-gray-700">
                                    <th class="px-4 py-3">#</th>
                                    <th class="px-4 py-3">Customer Name</th>
                                    <th class="px-4 py-3">City</th>
                                    <th class="px-4 py-3">Comment</th>
                                    <th class="px-4 py-3">Image</th>
                                    <th class="px-4 py-3">Added By</th>
                                    <th class="px-4 py-3">Creation Date</th>
                                    <th class="px-4 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-gray-800 divide-y divide-gray-700">
                                <?php 
                                $query = mysqli_query($con, "SELECT tbladmin.AdminName, tblboat.* FROM tblboat JOIN tbladmin ON tbladmin.ID = tblboat.AddedBy ORDER BY tblboat.ID DESC");
                                $cnt = 1;
                                if(mysqli_num_rows($query) > 0){
                                while($result = mysqli_fetch_array($query)) {
                                ?>
                                <tr class="text-gray-300">
                                    <td class="px-4 py-3 text-sm"><?php echo $cnt; ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo htmlentities($result['BoatName']); ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo htmlentities($result['Destination']); ?></td>
                                    <td class="px-4 py-3 text-sm max-w-xs overflow-hidden text-ellipsis"><?php echo htmlentities($result['Description']); ?></td>
                                    <td class="px-4 py-3">
                                        <img src="images/<?php echo htmlentities($result['Image']); ?>" alt="Testimonial Image" class="w-12 h-12 object-cover rounded-full">
                                    </td>
                                    <td class="px-4 py-3 text-sm"><?php echo htmlentities($result['AdminName']); ?></td>
                                    <td class="px-4 py-3 text-sm"><?php echo date('d-m-Y', strtotime($result['CreationDate'])); ?></td>
                                    <td class="px-4 py-3 text-sm flex items-center space-x-2">
                                        <a href="edit-testimonial.php?tid=<?php echo $result['ID']; ?>" class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-yellow-500 border border-transparent rounded-md active:bg-yellow-600 hover:bg-yellow-600 focus:outline-none focus:shadow-outline-yellow" aria-label="Edit">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                        <a href="manage-testimonials.php?action=delete&tid=<?php echo $result['ID']; ?>" class="px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-red-600 border border-transparent rounded-md active:bg-red-700 hover:bg-red-700 focus:outline-none focus:shadow-outline-red" onclick="return confirm('Do you really want to delete this data?');" aria-label="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php $cnt++; } } else { ?>
                                <tr>
                                    <td colspan="8" class="px-4 py-3 text-center text-gray-400">No testimonials found.</td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="sm:hidden w-full mt-4">
                    <?php
                    mysqli_data_seek($query, 0); // Reset result pointer for mobile view
                    if(mysqli_num_rows($query) > 0) {
                        while($result = mysqli_fetch_array($query)) {
                    ?>
                    <div class="bg-gray-800 rounded-lg shadow-md mb-4 overflow-hidden">
                        <div class="p-4 flex justify-between items-center cursor-pointer" onclick="toggleDetails('details-<?php echo $result['ID']; ?>')">
                            <div class="font-semibold text-lg text-white">
                                <?php echo htmlentities($result['BoatName']); ?>
                            </div>
                            <div class="text-sm text-gray-400 ml-4 flex-shrink-0">
                                <?php echo date('d-m-Y', strtotime($result['CreationDate'])); ?>
                                <i id="icon-<?php echo $result['ID']; ?>" class="fas fa-chevron-down ml-2 transform transition-transform"></i>
                            </div>
                        </div>

                        <div id="details-<?php echo $result['ID']; ?>" class="hidden p-4 pt-0">
                            <hr class="border-gray-700 my-2">
                            <div class="flex items-center space-x-4 mb-4">
                                <img src="images/<?php echo htmlentities($result['Image']); ?>" alt="Testimonial Image" class="w-16 h-16 object-cover rounded-full">
                                <div>
                                    <div class="text-gray-400">City</div>
                                    <div class="font-medium text-white"><?php echo htmlentities($result['Destination']); ?></div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="text-gray-400">Comment</div>
                                <div class="font-medium text-white"><?php echo htmlentities($result['Description']); ?></div>
                            </div>
                            <div class="mb-4">
                                <div class="text-gray-400">Added By</div>
                                <div class="font-medium text-white"><?php echo htmlentities($result['AdminName']); ?></div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="edit-testimonial.php?tid=<?php echo $result['ID']; ?>" class="flex-1 py-2 text-sm text-center font-medium text-white transition-colors duration-150 bg-yellow-500 border border-transparent rounded-lg active:bg-yellow-600 hover:bg-yellow-600 focus:outline-none focus:shadow-outline-yellow">
                                    <i class="fas fa-pencil-alt"></i> Edit
                                </a>
                                <a href="manage-testimonials.php?action=delete&tid=<?php echo $result['ID']; ?>" class="flex-1 py-2 text-sm text-center font-medium text-white transition-colors duration-150 bg-red-600 border border-transparent rounded-lg active:bg-red-700 hover:bg-red-700 focus:outline-none focus:shadow-outline-red" onclick="return confirm('Do you really want to delete this data?');">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                    } else {
                    ?>
                    <div class="px-4 py-3 text-center text-gray-400">No testimonials found.</div>
                    <?php } ?>
                </div>

            </div>
        </main>
        <?php include_once('includes/footer.php');?>
    </div>

    <script>
        function toggleDetails(id) {
            const details = document.getElementById(id);
            const icon = document.getElementById('icon-' + id.split('-')[1]);
            details.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }
    </script>
</body>
</html>
<?php } ?>