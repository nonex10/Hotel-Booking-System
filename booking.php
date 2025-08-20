<?php include 'header.html'; ?>
  <title>Hotel Booking System</title>


  <!-- Main Container -->

    <!-- Signup Form -->
    <div class="booking-container" id="signupForm">
      <div class="booking-form">
        <h2>Create New Account</h2>
        <form id="registerForm" action="register.php" method="POST">
          <label for="name">Name</label>
          <input type="text" id="name" name="name" required>
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>
          <button type="submit">Sign up</button>
        </form>
        <p>Already registered? <a href="login_page.php">Login</a></p>
      </div>
    </div>
  </div>

<?php include 'footer.html'; ?>