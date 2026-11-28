
<?php
include '../includes/db.php';

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    try {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $message);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $success = "Your message has been sent. Thank you for contacting us!";
    } catch (mysqli_sql_exception $exception) {
        error_log("Contact form submission failed: " . $exception->getMessage());
        $error = "Message could not be sent. Please try again.";
    }
}

include '../includes/header.php';
?>

<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: Arial, sans-serif;
        color: #172238;
        background: #f5f8f6;
    }

    .site-header {
        background: #fff;
        border-bottom: 1px solid #e8e8e4;
    }

    .nav-wrap {
        max-width: 1120px;
        margin: auto;
        padding: 15px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #172238;
        text-decoration: none;
        font-weight: bold;
        font-size: 20px;
    }

    .brand-mark {
        color: #128b8d;
        font-size: 25px;
    }

    .brand small {
        display: block;
        color: #7b8587;
        font-size: 9px;
        font-weight: normal;
        margin-top: 3px;
    }

    nav {
        display: flex;
        gap: 28px;
    }

    nav a {
        color: #253044;
        text-decoration: none;
        font-size: 14px;
    }

    nav a:hover,
    nav a:nth-child(4) {
        color: #128b8d;
    }

    .heading {
        text-align: center;
        padding: 46px 15px 27px;
    }

    .heading h1 {
        font-size: 38px;
        letter-spacing: -1px;
        margin: 11px 0 7px;
    }

    .heading p {
        color: #398184;
        font-size: 15px;
    }

    .eyebrow {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        background: #e4f4ef;
        color: #128b8d;
        font-size: 11px;
        font-weight: bold;
        letter-spacing: .8px;
        text-transform: uppercase;
    }

    .contact-layout {
        max-width: 1000px;
        margin: auto;
        padding: 0 24px 45px;
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 18px;
    }

    .left-column {
        display: grid;
        gap: 16px;
    }

    .panel {
        background: white;
        border: 1px solid #e8e7e1;
        border-radius: 17px;
        padding: 25px;
        box-shadow: 0 9px 24px rgba(25, 45, 50, .06);
    }

    .panel h2 {
        font-size: 19px;
        margin-bottom: 14px;
    }

    .detail {
        color: #566367;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 10px;
    }

    .detail strong {
        color: #128b8d;
        display: inline-block;
        min-width: 65px;
    }

    .contact-form label {
        display: block;
        font-size: 12px;
        font-weight: bold;
        margin: 11px 0 6px;
    }

    .contact-form input,
    .contact-form textarea {
        width: 100%;
        padding: 11px;
        border: 1px solid #d9dddc;
        border-radius: 9px;
        font-family: Arial, sans-serif;
        font-size: 13px;
    }

    .contact-form textarea {
        min-height: 105px;
        resize: vertical;
    }

    .contact-form input:focus,
    .contact-form textarea:focus {
        outline: 1px solid #128b8d;
        border-color: #128b8d;
    }

    .contact-form button {
        margin-top: 15px;
        width: 100%;
        padding: 12px;
        border: 0;
        border-radius: 20px;
        background: #128b8d;
        color: white;
        font-size: 13px;
        cursor: pointer;
        font-weight: bold;
        transition: background .2s ease, transform .2s ease;
    }

    .contact-form button:hover {
        background: #0c7274;
        transform: translateY(-1px);
    }

    .success {
        background: #e8f7ee;
        color: #176b3a;
        padding: 10px;
        border-radius: 6px;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .error {
        background: #fff0ef;
        color: #a12d25;
        padding: 10px;
        border-radius: 6px;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .hours {
        color: #566367;
        font-size: 13px;
        line-height: 2;
    }

    .contact-note {
        max-width: 1000px;
        margin: -20px auto 45px;
        padding: 0 24px;
    }

    .contact-note-inner {
        background: #e9f5f1;
        border-radius: 17px;
        padding: 20px 22px;
        color: #566367;
        font-size: 13px;
        line-height: 1.7;
        border-left: 4px solid #128b8d;
    }

    .contact-note-inner h2 {
        color: #172238;
        font-size: 16px;
        margin-bottom: 7px;
    }

    .site-footer {
        background: #142d35;
        color: white;
        margin-top: 45px;
        padding: 32px 24px 15px;
    }

    .footer-inner {
        max-width: 1072px;
        margin: auto;
        display: flex;
        justify-content: space-between;
        gap: 25px;
    }

    .footer-inner h2 {
        font-size: 19px;
        margin-bottom: 9px;
    }

    .footer-inner p {
        color: #d1dddd;
        font-size: 13px;
        line-height: 1.8;
    }

    .footer-bottom {
        max-width: 1072px;
        margin: 22px auto 0;
        border-top: 1px solid #456068;
        padding-top: 14px;
        text-align: center;
        color: #c5d1d2;
        font-size: 12px;
    }

    @media(max-width: 760px) {
        .nav-wrap {
            flex-direction: column;
        }

        nav {
            gap: 16px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .contact-layout {
            grid-template-columns: 1fr;
        }

        .footer-inner {
            flex-direction: column;
        }
    }
</style>

<main>
    <section class="heading">
        <span class="eyebrow">A friendly hello goes a long way</span>
        <h1>Contact Us</h1>
        <p>We're Here to Help</p>
    </section>

    <section class="contact-layout">
        <div class="left-column">
            <div class="panel">
                <h2>Contact Details</h2>
                <p class="detail"><strong>Phone</strong> +91 98765 43210</p>
                <p class="detail"><strong>Email</strong> hello@freshfold.com</p>
                <p class="detail"><strong>Address</strong> Kolkata, West Bengal, India</p>
            </div>

            <div class="panel">
                <h2>Opening Hours</h2>
                <div class="hours">
                    <p>Monday – Friday &nbsp;&nbsp; 8:00 AM – 8:00 PM</p>
                    <p>Saturday &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 9:00 AM – 6:00 PM</p>
                    <p>Sunday &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 10:00 AM – 4:00
                        PM</p>
                </div>
            </div>
        </div>

        <div class="panel">
            <h2>Send a Message</h2>
            <p class="detail">Share a few details about what you need, and our team will be glad to help.</p>

            <?php if ($success != "") { ?>
                <p class="success"><?php echo $success; ?></p>
            <?php } ?>

            <?php if ($error != "") { ?>
                <p class="error"><?php echo $error; ?></p>
            <?php } ?>

            <form class="contact-form" method="POST" action="">
                <label>Your Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>

                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>

                <label>Subject</label>
                <input type="text" name="subject" placeholder="What is this regarding?" required>

                <label>Message</label>
                <textarea name="message" placeholder="How can we help?" required></textarea>

                <button type="submit" name="send_message">Send Message &nbsp; →</button>
            </form>
        </div>
    </section>

    <section class="contact-note">
        <div class="contact-note-inner">
            <h2>What happens next?</h2>
            <p>Once you send your message, we will review your request and follow up using the contact details you
                provide. For the quickest help, include the type of items you have and any special care needs.</p>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>