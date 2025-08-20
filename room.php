<?php include 'header.html'; ?>
  <title>Room Selection</title>

  <main>
    <div class="main-contents">
      <h1>Our Rooms</h1>
      <section class="room-options">
        <div class="room">
          <img src="deluxe.jpg" alt="Deluxe Room">
          <h2>Deluxe Room</h2>
          <p>Our deluxe room is ideal for travellers looking for comfort & security with modern amenities & a touch of exotic for a plush experience.</p>
          <p class="price">$200 per night</p>
          <button onclick="openModalForDeluxeRoom()">Book Now</button>
        </div>
        
        <div class="room">
          <img src="suite.jpg" alt="Suite Room">
          <h2>Suite Room</h2>
          <p>Our suites provide luxurious amenities for ultimate comfort & privacy with ample space for small meet & greets.</p>
          <p class="price">$300 per night</p>
          <button onclick="openModalForSuiteRoom()">Book Now</button>
        </div>
        <div class="room">
          <img src="vip.png" alt="VIP Villa">
          <h2>VIP Villa</h2>
          <p>Our VIP Villas offer unparalleled luxury, spanning 120sq.m with stunning resort views, private pool, an al fresco shower and exceptional indulgence for guests.</p>
          <p class="price">$500 per night</p>
          <button onclick="openModalForVipVilla()">Book Now</button>
        </div>
      </section>
    </div>
  </main>

  <!-- Modal for Booking Form -->
  <div id="bookingModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h2>Booking Form</h2>
      <form id="bookingForm" action="book_room.php" method="POST">
        <input type="hidden" id="roomType" name="room_type" value="">
    
        <label for="checkin">Check-in Date:</label>
        <input type="date" id="checkin" name="checkin" required>
    
        <label for="checkout">Check-out Date:</label>
        <input type="date" id="checkout" name="checkout" required>
    
        <label for="time">Time:</label>
        <input type="time" id="time" name="time" required>
    
        <button type="submit">Submit</button>
    </form>
    
    </div>
  </div>


  <script>
    // Get the modal
var modal = document.getElementById("bookingModal");

// Function to open the modal
function openModal(roomType) {
    document.getElementById("roomType").value = roomType;
    modal.style.display = "block";
}

// Example usage
function openModalForDeluxeRoom() {
    openModal("Deluxe Room");
}

function openModalForSuiteRoom() {
    openModal("Suite Room");
}

function openModalForVipVilla() {
    openModal("Vip Villa");
}

// Function to close the modal
function closeModal() {
    modal.style.display = "none";
}

// Close the modal if the user clicks outside of it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

  </script>

<?php include 'footer.html'; ?>