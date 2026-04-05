//banner reveal//
function revealOnScroll() {
    const banners = document.querySelectorAll(".banner-card");
    const windowHeight = window.innerHeight;

    banners.forEach(banner => {
        const rect = banner.getBoundingClientRect();
        if (rect.top < windowHeight - 100) {
            banner.classList.add("active");
        }
    });
}

window.addEventListener("scroll", revealOnScroll);
window.addEventListener("load", revealOnScroll); // Also check on load


//--//




/* CART */
function addToCart(id) {
    fetch("add_to_cart.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "pid=" + id
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message);
        if (data.status === 'success') {
            const badge = document.getElementById('cart-count');
            if (badge) {
                badge.innerText = parseInt(badge.innerText) + 1;
            }
        }
    })
    .catch(error => {
        console.error("Error:", error);
    });
}

// Global Wishlist
function addToWishlist(id) {
    fetch("add_to_wishlist.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "pid=" + id
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message);
        if (data.status === 'added' || data.status === 'removed') {
            const badge = document.getElementById('wishlist-count');
            if (badge) {
                let current = parseInt(badge.innerText);
                badge.innerText = (data.status === 'added') ? current + 1 : current - 1;
            }
        }
    })
    .catch(error => {
        console.error("Error:", error);
    });
}

/* Banner Logic */
let slideIndex = 1;
showSlides(slideIndex);

// Auto Slide every 3 seconds
let slideInterval = setInterval(() => {
    plusSlides(1);
}, 3000);

function plusSlides(n) {
    showSlides(slideIndex += n);
    resetTimer(); // Reset timer on manual interaction
}

function currentSlide(n) {
    showSlides(slideIndex = n);
    resetTimer();
}

function showSlides(n) {
    let i;
    let slides = document.getElementsByClassName("banner-slide");
    let dots = document.getElementsByClassName("dot");

    if (!slides || slides.length === 0) return; // Guard clause

    if (n > slides.length) { slideIndex = 1 }
    if (n < 1) { slideIndex = slides.length }

    for (i = 0; i < slides.length; i++) {
        slides[i].className = slides[i].className.replace(" active", "");
    }
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
    }

    if (slides[slideIndex - 1]) slides[slideIndex - 1].className += " active";
    if (dots[slideIndex - 1]) dots[slideIndex - 1].className += " active";
}

function resetTimer() {
    clearInterval(slideInterval);
    slideInterval = setInterval(() => {
        plusSlides(1);
    }, 3000);
}

// Countdown Timer Logic
function startCountdown() {
    // Set a date 3 days from now for the flash sale
    const countdownDate = new Date().getTime() + (3 * 24 * 60 * 60 * 1000);

    const x = setInterval(function() {
        const now = new Date().getTime();
        const distance = countdownDate - now;

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        const elDays = document.getElementById("cd-days");
        if(elDays) {
            elDays.innerHTML = days.toString().padStart(2, '0');
            document.getElementById("cd-hours").innerHTML = hours.toString().padStart(2, '0');
            document.getElementById("cd-minutes").innerHTML = minutes.toString().padStart(2, '0');
            document.getElementById("cd-seconds").innerHTML = seconds.toString().padStart(2, '0');
        } else {
            clearInterval(x); // element not found on this page, stop timer
        }

        if (distance < 0) {
            clearInterval(x);
            if(elDays) {
                document.getElementById("countdownTimer").innerHTML = "EXPIRED";
            }
        }
    }, 1000);
}
document.addEventListener("DOMContentLoaded", startCountdown);