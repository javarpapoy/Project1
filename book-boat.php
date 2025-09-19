<?php session_start();
// Database Connection
include('includes/config.php');
if(isset($_POST['submit'])){

$boatid=$_GET['bid'];
$fname=$_POST['fname'];
$emailid=$_POST['emailid'];
$phonenumber=$_POST['phonenumber'];
$bookingdatefrom=$_POST['bookingdatefrom'];
$bookingdateto=$_POST['bookingdateto'];
$bookingtime=$_POST['bookingtime'];
$nopeople=$_POST['nopeople'];
$notes=$_POST['notes'];
$bno=mt_rand(100000000,9999999999);

  $ret=mysqli_query($con,"SELECT * FROM tblbookings where ('$bookingdatefrom' BETWEEN date(BookingDateFrom) and date(BookingDateTo) || '$bookingdateto' BETWEEN date(BookingDateFrom) and date(BookingDateTo) || date(BookingDateFrom) BETWEEN '$bookingdatefrom' and '$bookingdateto') and BoatID='$boatid' and BookingStatus='Accepted'");
     $count=mysqli_num_rows($ret);

  if($count==0){


//Code for Insertion
$query=mysqli_query($con,"insert into tblbookings(BoatID,BookingNumber,FullName,EmailId,PhoneNumber,BookingDateFrom,BookingDateTo,BookingTime,NumnerofPeople,Notes) values('$boatid','$bno','$fname','$emailid','$phonenumber','$bookingdatefrom','$bookingdateto','$bookingtime','$nopeople','$notes')");
if($query){
echo '<script>alert("Your boat booking request has been sent successfully. Booking number is "+"'.$bno.'")</script>';
echo "<script type='text/javascript'> document.location = 'services.php'; </script>";
} else {
echo "<script>alert('Something went wrong. Please try again.');</script>";
}

} 

else {
echo "<script>alert('Boat not available for these dates. Please select the diffrent dates');</script>";
}}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Booking System</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta http-equiv="Content-Language" content="en">

    <!-- External CSS Files -->
    <link href="https://fonts.googleapis.com/css?family=Oswald:400,700|Dancing+Script:400,700|Muli:300,400" rel="stylesheet">
    <link rel="stylesheet" href="fonts/icomoon/style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/main.css">
    <link href="css/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="css/vendor/aos/aos.css" rel="stylesheet">
    <link href="css/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

</head>
<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

    <div class="site-wrap">
        <!-- Navbar -->
        <?php include_once("includes/navbar.php"); ?>

        <!-- Booking Section -->
        <div class="site-section" style="padding: 5em 0;">
            <div class="container">
                <div class="row justify-content-center mb-5">
                    <div class="col-md-7 text-center">
                        <h2 class="heading-92913 text-black">Book Now</h2>
                        <p class="lead">Please fill in the details below to book your service.</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <form method="POST" action="" class="p-5 border rounded shadow">
                            <div class="form-group">
                                <label for="fname">Full Name</label>
                                <input type="text" name="fname" id="fname" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="emailid">Email Address</label>
                                <input type="email" name="emailid" id="emailid" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="phonenumber">Phone Number</label>
                                <input type="text" name="phonenumber" id="phonenumber" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="bookingdatefrom">Booking Start Date</label>
                                <input type="date" name="bookingdatefrom" id="bookingdatefrom" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="bookingdateto">Booking End Date</label>
                                <input type="date" name="bookingdateto" id="bookingdateto" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="bookingtime">Booking Time</label>
                                <input type="time" name="bookingtime" id="bookingtime" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="nopeople">Number Of Bags</label>
                                <input type="number" name="nopeople" id="nopeople" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="notes">Additional Notes</label>
                                <textarea name="notes" id="notes" class="form-control"></textarea>
                            </div>
                            <button type="submit" name="submit" class="btn btn-primary btn-block">Book Now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php include_once("includes/footer.php"); ?>
    </div>

    <!-- Scripts -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>