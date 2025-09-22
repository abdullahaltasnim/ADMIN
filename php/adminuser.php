<?php

declare(strict_types=1);
session_start();


if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf'];


function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
function h($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}


$flashSuccess = "";
$flashError   = "";
$newsletterEmailErr = "";
$newsletterEmail    = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_ok = isset($_POST['csrf']) && hash_equals($csrf, (string)$_POST['csrf']);

    if (isset($_POST['delete_submit'])) {
        $uid = isset($_POST['user_id']) ? test_input($_POST['user_id']) : '';
        $utp = isset($_POST['user_type']) ? test_input($_POST['user_type']) : '';

        if (!$csrf_ok) {
            $flashError = "Invalid request.";
        } elseif ($uid === '' || !preg_match('/^\d+$/', $uid)) {
            $flashError = "Invalid user id.";
        } else {

            $flashSuccess = "User #{$uid} Deleted Successfully.";
        }
    }


    if (isset($_POST['newsletter_submit'])) {
        if (!$csrf_ok) {
            $flashError = "Invalid request.";
        } else {
            if (empty($_POST["newsletter_email"])) {
                $newsletterEmailErr = "Email is required";
            } else {
                $newsletterEmail = test_input($_POST["newsletter_email"]);
                if (!filter_var($newsletterEmail, FILTER_VALIDATE_EMAIL)) {
                    $newsletterEmailErr = "Invalid email format";
                }
            }
            if ($newsletterEmailErr === "" && $flashError === "") {

                $flashSuccess = "Thanks! You have been subscribed.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="EDGE">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <link rel="stylesheet" href="../css/adminuser.css">
</head>

<body>
    <div class="container">

        <nav class="navbar">
            <ul class="nav-links">
                <li><a href="../php/admindash.php">Home</a></li>
                <li><a href="../php/adminorder.php">Orders</a></li>
                <li><a href="../php/adminproduct.php">Products</a></li>
                <li><a href="../php/adminuser.php">Users</a></li>
                <li><a href="../php/adminprofile.php" class="active">Profile</a></li>
            </ul>
        </nav>

        <div class="logout1"> <a href="../php/admindash.php">Logout</a> </div>

        <h2 class="middletitle">USER ACCOUNTS</h2>


        <section class="users-grid">
            <article class="user-card">
                <img src="../Images/userphoto.jpg" alt="user" class="avatar">
                <h5>User ID: 10001</h5>
                <h5>Placed On: 01-Sept-2025</h5>
                <h5>User Name: Monkey D. Luffy</h5>
                <h5>User Email: luffymonkeyd07@gmail.com</h5>
                <h5>User Type: CUSTOMER</h5>

                <div class="btn-cc">
                    <form action="#" method="post" onsubmit="return confirm('Delete user #10001?');"
                        style="display:inline;">
                        <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>">
                        <input type="hidden" name="user_id" value="10001">
                        <input type="hidden" name="user_type" value="CUSTOMER">
                        <button class="middleorder" type="submit" name="delete_submit">Delete</button>
                    </form>
                </div>
            </article>

            <article class="user-card">
                <img src="../Images/userphoto.jpg" alt="user" class="avatar">
                <h5>User ID: 20001</h5>
                <h5>Joined On: 05-Sept-2025</h5>
                <h5>User Name: Nami</h5>
                <h5>User Email: nami.staff@skyline.com</h5>
                <h5>User Type: STAFF</h5>

                <div class="btn-cc">
                    <form action="#" method="post" onsubmit="return confirm('Delete user #20001?');"
                        style="display:inline;">
                        <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>">
                        <input type="hidden" name="user_id" value="20001">
                        <input type="hidden" name="user_type" value="STAFF">
                        <button class="middleorder" type="submit" name="delete_submit">Delete</button>
                    </form>
                </div>
            </article>

            <article class="user-card">
                <img src="../Images/userphoto.jpg" alt="user" class="avatar">
                <h5>User ID: 20002</h5>
                <h5>Joined On: 06-Sept-2025</h5>
                <h5>User Name: Sanji</h5>
                <h5>User Email: sanji.staff@skyline.com</h5>
                <h5>User Type: STAFF</h5>

                <div class="btn-cc">
                    <form action="#" method="post" onsubmit="return confirm('Delete user #20002?');"
                        style="display:inline;">
                        <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>">
                        <input type="hidden" name="user_id" value="20002">
                        <input type="hidden" name="user_type" value="STAFF">
                        <button class="middleorder" type="submit" name="delete_submit">Delete</button>
                    </form>
                </div>
            </article>
        </section>


        <footer class="footer">
            <div class="footer-content">
                <div class="footer-section" id="contact-section">
                    <h3>Contact Us</h3>
                    <p>Email: <a href="mailto:info@skylinecoffee.com">info@skylinecoffee.com</a></p>
                    <p>Phone: <a href="tel:+8801234567890">+880 123 456 7890</a></p>
                    <p>Address: 123 Skyline Avenue, Dhaka</p>
                </div>

                <div class="footer-section" id="about-section">
                    <h3>About Us</h3>
                    <p>We are passionate about serving the finest coffee, crafted with love and expertise. Join us for a
                        unique coffee experience!</p>
                </div>

                <div class="footer-section">
                    <h3>Newsletter</h3>
                    <p>Subscribe for exclusive offers!</p>

                    <?php if ($newsletterEmailErr === "" && isset($_POST['newsletter_submit']) && !$flashError): ?>
                        <div class="success" style="margin:6px 0 10px;">Thanks! You have been subscribed.</div>
                    <?php endif; ?>
                    <?php if ($newsletterEmailErr !== ""): ?>
                        <div class="error" style="margin:6px 0 10px;"><?php echo h($newsletterEmailErr); ?></div>
                    <?php endif; ?>
                    <?php if (!isset($_POST['newsletter_submit'])): ?>
                        <div class="success" style="margin:6px 0 10px;">Thanks! You have been subscribed.</div>
                        <div class="error" style="margin:6px 0 10px;">Please enter a valid email address.</div>
                    <?php endif; ?>

                    <form action="#" method="post" novalidate>
                        <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>">
                        <input type="email" name="newsletter_email" placeholder="Enter your email"
                            class="newsletter-input" value="<?php echo h($newsletterEmail); ?>" required />
                        <button class="btn newsletter-btn" type="submit" name="newsletter_submit">Subscribe</button>
                    </form>
                </div>

                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div class="social-links">
                        <a href="https://facebook.com" class="social-icon" aria-label="Facebook">
                            <img src="https://img.icons8.com/ios-filled/50/ffffff/facebook-new.png" alt="Facebook Logo"
                                class="social-logo" />
                        </a>
                        <a href="https://instagram.com" class="social-icon" aria-label="Instagram">
                            <img src="https://img.icons8.com/ios-filled/50/ffffff/instagram-new.png"
                                alt="Instagram Logo" class="social-logo" />
                        </a>
                        <a href="https://x.com" class="social-icon" aria-label="X">
                            <img src="https://img.icons8.com/ios-filled/50/ffffff/x.png" class="social-logo"
                                alt="X (formerly Twitter)" />
                        </a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>Skyline Coffee Shop - Where Every Sip Tells a Story</p>
                <p>&copy; 2025 Skyline Coffee Shop. All rights reserved.</p>
            </div>
        </footer>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {


            const logoutLink = document.querySelector(".logout1 a");
            if (logoutLink) {
                logoutLink.addEventListener("click", function(e) {
                    if (!confirm("Are you sure you want to logout?")) {
                        e.preventDefault(); // Prevent logout if user cancels
                    }
                });
            }


            const deleteButtons = document.querySelectorAll("form[onsubmit^='return confirm']");
            deleteButtons.forEach(button => {
                button.addEventListener("submit", function(e) {
                    const userId = e.target.querySelector("input[name='user_id']").value;
                    const confirmation = confirm(`Are you sure you want to delete user #${userId}?`);
                    if (!confirmation) {
                        e.preventDefault();
                    }
                });
            });


            const formBtn = document.querySelector(".newsletter-btn");
            formBtn.addEventListener("click", function() {
                const email = document.querySelector(".newsletter-input").value.trim();
                if (!email) {
                    alert("Please enter your email!");
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    alert("Please enter a valid email!");
                } else {

                }
            });
        });
    </script>

</body>

</html>