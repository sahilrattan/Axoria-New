<!DOCTYPE html>

<html>

<head>

  <meta charset="UTF-8">

  <title>Signup</title>

  <link rel="stylesheet" href="style.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>





  <div class="split-screen">
    <div class="login-wrapper">
      <div class="login-left-pane">
        <div class="overlay"></div>
        <div class="content fade-slide-up">
          <h1>Join Axoria Today!</h1>
          <p>Create an account to unlock premium fashion perks, track orders, and discover exclusive early-access
            collections.</p>
        </div>
      </div>

      <div class="login-right-pane">
        <div class="login-box fade-slide-up" style="animation-delay: 0.2s;">
          <h2>Create Account</h2>

          <form action="signup.php" method="POST">
            <div class="input-group">
              <label>Username</label>
              <input type="text" name="username" placeholder="Enter username" required>
            </div>

            <div class="input-group">
              <label>Email Address</label>
              <input type="email" name="email" placeholder="Enter email" required>
            </div>

            <div class="input-group">
              <label>Password</label>
              <input type="password" name="password" placeholder="Enter password" required>
            </div>

            <div class="extra-options" style="margin-bottom: 25px;">
              <a href="login.php">Already have an account?</a>
            </div>

            <button type="submit" name="signup" class="login-btn">Sign Up</button>
          </form>
        </div>
      </div>
    </div>
  </div>





  <?php

include("db.php");



if (isset($_POST['signup'])) {

  $urname = $_POST['username'];

  $uremail = $_POST['email'];

  $pwd = $_POST['password'];



  $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");

  $stmt->bind_param("sss", $urname, $uremail, $pwd);



  if ($stmt->execute()) {

    echo "<script>alert('Data inserted into database'); window.location.href = 'home.php';</script>";

  }

  else {

    echo "<script>alert('Failed to insert data');</script>";

  }

  $stmt->close();

}

?>





  <!-- Dynamic Product Navigation -->

  <script>

    document.addEventListener("DOMContentLoaded", function () {

      const cards = document.querySelectorAll(".product-card");

      cards.forEach(card => {

        // Remove existing onclick

        card.removeAttribute("onclick");



        card.addEventListener("click", function (e) {

          // Do not navigate if add to cart button is clicked

          if (e.target.tagName.toLowerCase() === 'button') {

            return;

          }

          const imgEl = this.querySelector("img");

          const nameEl = this.querySelector("h3");

          const priceEl = this.querySelector("p");



          const img = imgEl ? imgEl.src : "";

          const name = nameEl ? nameEl.innerText : "Product Name";

          const price = priceEl ? priceEl.innerText : "0";



          window.location.href = `product.html?name=${encodeURIComponent(name)}&price=${encodeURIComponent(price)}&image=${encodeURIComponent(img)}`;

        });

      });

    });

  </script>





  <!-- Global Wishlist Logic -->

  <script>

    document.addEventListener("DOMContentLoaded", function () {

      updateWishlistBadges();



      // Attach wishlist events to buttons

      const wishlistBtns = document.querySelectorAll(".wishlist-btn");

      wishlistBtns.forEach(btn => {

        btn.addEventListener("click", function (e) {

          e.stopPropagation(); // Prevent product card click navigation

          const card = this.closest(".product-card") || this.closest(".product-right");

          if (!card) return;



          const imgEl = card.querySelector("img") || document.getElementById("product-img");

          const nameEl = card.querySelector("h3") || document.getElementById("product-name");

          const priceEl = card.querySelector("p") || document.getElementById("product-price");



          const item = {

            name: nameEl ? nameEl.innerText : "Product",

            price: priceEl ? priceEl.innerText.replace(/[^0-9.]/g, '') : "0",

            image: imgEl ? imgEl.src : ""

          };



          toggleWishlist(item, this);

        });

      });

    });



    function toggleWishlist(item, btnElement) {

      let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

      const existingIndex = wishlist.findIndex(w => w.name === item.name);



      if (existingIndex > -1) {

        wishlist.splice(existingIndex, 1);

        btnElement.classList.remove("active");

        btnElement.style.color = "#ccc";

      } else {

        wishlist.push(item);

        btnElement.classList.add("active");

        btnElement.style.color = "white";

      }



      localStorage.setItem("wishlist", JSON.stringify(wishlist));

      updateWishlistBadges();

    }



    function updateWishlistBadges() {

      let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

      const badges = document.querySelectorAll("#wishlist-count, .wishlist-badge");

      badges.forEach(badge => {

        badge.innerText = wishlist.length;

      });



      // Update button states on load

      const wishlistBtns = document.querySelectorAll(".wishlist-btn");

      wishlistBtns.forEach(btn => {

        const card = btn.closest(".product-card") || btn.closest(".product-right");

        if (!card) return;

        const nameEl = card.querySelector("h3") || document.getElementById("product-name");

        const name = nameEl ? nameEl.innerText : "";

        const existingIndex = wishlist.findIndex(w => w.name === name);

        if (existingIndex > -1) {

          btn.classList.add("active");

          btn.style.color = "white";

        } else {

          btn.classList.remove("active");

          btn.style.color = "#ccc";

        }

      });

    }

  </script>



</body>

</html>