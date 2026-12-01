<?php
$pageTitle = "Contact Us - TerraceCraft";
include 'header.php';
?>

<!-- PAGE TITLE -->
<section class="page-title">
    <h2>Contact Us</h2>
    <p>We'd love to hear from you. Get in touch with us!</p>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section">
    <div class="container">
        <div class="contact-grid">

            <!-- CONTACT INFO -->
            <div class="contact-info">
                <h2>Get In Touch</h2>
                <p>Have a question or want to discuss a project? Reach out to us using any of the methods below. We respond within 24 hours.</p>

                <div class="info-item">
                    <h3>📞 Phone</h3>
                    <p>+91 98765 43210</p>
                    <p>+91 91234 56789</p>
                </div>

                <div class="info-item">
                    <h3>✉️ Email</h3>
                    <p>info@terracecraft.com</p>
                    <p>support@terracecraft.com</p>
                </div>

                <div class="info-item">
                    <h3>📍 Address</h3>
                    <p>123, Terrace Tower,<br>Main Road,<br>Your City - 400001,<br>India</p>
                </div>

                <div class="info-item">
                    <h3>🕒 Working Hours</h3>
                    <p>Monday - Saturday: 9:00 AM - 7:00 PM</p>
                    <p>Sunday: 10:00 AM - 4:00 PM</p>
                </div>
            </div>

            <!-- CONTACT FORM -->
            <div class="contact-form">
                <h2>Send Us a Message</h2>
                <form action="#" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required placeholder="Enter your name">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required placeholder="Enter your email">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required placeholder="Enter your phone number">
                    </div>

                    <div class="form-group">
                        <label for="service">Service Interested In</label>
                        <select id="service" name="service">
                            <option value="">-- Select a Service --</option>
                            <option value="terrace-greenery">Terrace Greenery</option>
                            <option value="terrace-decoration">Terrace Decoration</option>
                            <option value="rooftop-restaurant">Rooftop Restaurant Setup</option>
                            <option value="complete-setup">Complete Terrace Setup</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Your Message *</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Tell us about your project..."></textarea>
                    </div>

                    <button type="submit" class="btn">Send Message</button>
                </form>
            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>