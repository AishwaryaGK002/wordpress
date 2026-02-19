<?php include 'includes/header.php'; ?>

<main>

<section class="hero">
    <div class="container">
        <h2>Contact Us</h2>

        <form id="contactForm">
            <input type="text" placeholder="Your Name" required>
            <input type="email" placeholder="Your Email" required>
            <textarea placeholder="Your Message" rows="5" required></textarea>
            <button type="submit">Send Message</button>
        </form>

        <h3>Contact Info</h3>
        <p>📞 +91 9876543210</p>
        <p>📧 restaurant@example.com</p>

        <h3>Follow Us</h3>
        <div class="social-links">
            <a href="#">Facebook</a>
            <a href="#">Instagram</a>
            <a href="#">Twitter</a>
        </div>
    </div>
</section>

</main>

<script>
document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault();
    alert("Message Sent Successfully!");
    this.reset();
});
</script>

<?php include 'includes/footer.php'; ?>
