<?php include 'header.html'; ?>
  <title>Contact Us - Hotel Booking System</title>


  <div class="main-content">
    <div class="contact-container">
      <h1>Contact Us</h1>
      <p>We would love to hear from you! Please fill out the form below and we will get in touch with you shortly.</p>
      
      <form id="contactForm">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" >
        <span class="error" id="nameError"></span>
      
        <label for="email">Email</label>
        <input type="email" id="email" name="email" >
        <span class="error" id="emailError"></span>
      
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5"></textarea>
      
        <button type="submit">Send Message</button>
      </form>
      
    </div>
  </div>

  <script src="script.js"></script>
  <?php include 'footer.html'; ?>