
<style>
.site-footer {
    background: #142d35;
    color: white;
    padding: 45px 8% 15px;
    margin-top: 50px;
    font-family: Arial, sans-serif;
}

.footer-container {
    max-width: 1150px;
    margin: auto;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 40px;
}

.footer-logo {
    font-size: 25px;
    color: #ffffff;
    margin-bottom: 15px;
}

.footer-logo span {
    color: #19a2a2;
}

.footer-about p {
    color: #c4d1d2;
    line-height: 1.7;
    font-size: 14px;
    max-width: 350px;
}

.footer-column h3 {
    font-size: 17px;
    margin-bottom: 18px;
    color: #ffffff;
}

.footer-column a {
    display: block;
    color: #c4d1d2;
    text-decoration: none;
    margin-bottom: 12px;
    font-size: 14px;
}

.footer-column a:hover {
    color: #19a2a2;
}

.footer-column p {
    color: #c4d1d2;
    font-size: 14px;
    margin-bottom: 13px;
    line-height: 1.5;
}

.footer-bottom {
    max-width: 1150px;
    margin: 35px auto 0;
    border-top: 1px solid #40565d;
    padding-top: 18px;
    display: flex;
    justify-content: space-between;
    gap: 15px;
    color: #aebfc1;
    font-size: 13px;
}

.footer-bottom a {
    color: #19a2a2;
    text-decoration: none;
}

@media (max-width: 700px) {
    .footer-container {
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .footer-bottom {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<footer class="site-footer">

    <div class="footer-container">

        <div class="footer-about">
            <h2 class="footer-logo">
                Fresh<span>Fold</span> Laundry
            </h2>

            <p>
                Clean clothes. Brighter days.
                We provide quality washing, ironing and
                dry cleaning services to make your daily
                life easier and more comfortable.
            </p>
        </div>

        <div class="footer-column">
            <h3>Quick Links</h3>
            <a href="/laundry/index.php">Home</a>
            <a href="/laundry/pages/service.php">Services</a>
            <a href="/laundry/pages/about.php">About</a>
            <a href="/laundry/pages/contact.php">Contact</a>

        </div>

        <div class="footer-column">
            <h3>Contact Information</h3>

            <p>Phone: +91 98765 43210</p>
            <p>Email: hello@freshfold.com</p>
            <p>Location: Kolkata, West Bengal, India</p>
            <p>Working Hours: 8 AM - 8 PM</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>
            &copy; 2026 FreshFold Laundry.
            All Rights Reserved.
        </p>

        <p>
            Clean Clothes. <a href="/laundry/index.php">Brighter Days.</a>
        </p>
    </div>

</footer>

</body>
</html>
