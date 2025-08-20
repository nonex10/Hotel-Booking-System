<?php include 'header.html'; ?>
  <title>Login Form</title>

  <div class="container">
    <div class="login-container">
      <div class="login-form">
        <h2>Login</h2>
        <form id="loginForm" action="login.php" method="POST">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" required>
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>
          <button type="submit">Login</button>
        </form>
      </div>
    </div>
  </div>

<?php include 'footer.html'; ?>