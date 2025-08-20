<?php include 'header.html'; ?>
    <title>Home</title>


    <header>
        <div class="home-page">
            <?php 
            date_default_timezone_set('Asia/Kathmandu');
                $hour = date("H");
                if ($hour < 12) {
                    $greeting = "Good morning";
                } elseif ($hour < 18) {
                    $greeting = "Good afternoon";
                } else {
                    $greeting = "Good evening";
                }
                echo "<h1>$greeting!</h1>";
            ?>
            <h1>Welcome to Our Hotel.</h1>
            <p>Experience comfort, convenience, and luxury at our premier hotel. We offer top-notch amenities and services to ensure an unforgettable stay.</p>
            <a href="booking.html" class="btn-primary">Book Now</a>
        </div>
    </header>

<?php include 'footer.html'; ?>