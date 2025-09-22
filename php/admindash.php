<?php

session_start();

if (!isset($_SESSION['admin_logged_in'])) {
}

if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    session_unset();
    session_destroy();
    header("Location: ../php/admindash.php");
    exit;
}

$newsletterEmailErr = "";
$newsletterEmail    = "";
$successMsg         = "";


function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (empty($_POST["newsletter_email"])) {
        $newsletterEmailErr = "Email is required";
    } else {
        $newsletterEmail = test_input($_POST["newsletter_email"]);
        if (!filter_var($newsletterEmail, FILTER_VALIDATE_EMAIL)) {
            $newsletterEmailErr = "Invalid email format";
        }
    }


    if ($newsletterEmailErr === "") {

        $successMsg = "Thank you for subscribing, {$newsletterEmail}!";
    }
}


$totalPendings      = "$20/-";
$completedOrdersVal = "$22/-";
$ordersPlaced       = "3";
$productsAdded      = "9";
$totalUsers         = "5";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/admindash.css" />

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


        <div class="logout1">
            <a href="?logout=1">Logout</a>
        </div>


        <h2 class="title">DASHBOARD</h2>

        <div class="box">
            <div class="btn-dash">
                <h2 class="middleprice"><?php echo htmlspecialchars($totalPendings); ?></h2>
                <div class="btn-cc">
                    <span class="middletotal">Total Pendings</span>
                    <button class="middleorder"><a href="../php/adminorder.php" class="zx">See Orders</a></button>
                </div>
            </div>

            <div class="btn-dash">
                <h2 class="middleprice"><?php echo htmlspecialchars($completedOrdersVal); ?></h2>
                <div class="btn-cc">
                    <span class="middletotal">Completed Orders</span>
                    <button class="middleorder"><a href="../php/adminorder.php" class="zx">See Orders</a></button>
                </div>
            </div>

            <div class="btn-dash">
                <h2 class="middleprice"><?php echo htmlspecialchars($ordersPlaced); ?></h2>
                <div class="btn-cc">
                    <span class="middletotal">Orders Placed</span>
                    <button class="middleorder"><a href="../php/adminorder.php" class="zx">See Orders</a></button>
                </div>
            </div>

            <div class="btn-dash">
                <h2 class="middleprice"><?php echo htmlspecialchars($productsAdded); ?></h2>
                <div class="btn-cc">
                    <span class="middletotal">Product Added</span>
                    <button class="middleorder"><a href="../php/adminproduct.php" class="zx">See Products</a></button>
                </div>
            </div>

            <div class="btn-dash">
                <h2 class="middleprice"><?php echo htmlspecialchars($totalUsers); ?></h2>
                <div class="btn-cc">
                    <span class="middletotal">Total Users</span>
                    <button class="middleorder"><a href="../php/adminuser.php" class="zx">See Accounts</a></button>
                </div>
            </div>
        </div>
    </div>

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
                <p>We are passionate about serving the finest coffee, crafted with love and expertise. Join us for a unique coffee experience!</p>
            </div>

            <div class="footer-section">
                <h3>Newsletter</h3>
                <p>Subscribe for exclusive offers!</p>

                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="newsletter-row">
                        <input
                            type="email"
                            name="newsletter_email"
                            placeholder="Enter your email"
                            class="newsletter-input"
                            value="<?php echo htmlspecialchars($newsletterEmail); ?>"
                            aria-describedby="newsletterEmailErrId" />
                        <button type="submit" class="btn newsletter-btn">Subscribe</button>
                    </div>
                    <span id="newsletterEmailErrId" class="error">
                        <?php echo $newsletterEmailErr; ?>
                    </span>
                </form>

                <?php if (!empty($successMsg)): ?>
                    <p class="success"><?php echo htmlspecialchars($successMsg); ?></p>
                <?php endif; ?>

                <div class="your-input">
                    <strong>Your Input:</strong>
                    <div>Email: <?php echo $newsletterEmail !== "" ? htmlspecialchars($newsletterEmail) : "—"; ?></div>
                </div>
            </div>

            <div class="footer-section">
                <h3>Follow Us</h3>
                <div class="social-links">
                    <a href="https://facebook.com" class="social-icon" aria-label="Facebook">
                        <img src="https://img.icons8.com/ios-filled/50/ffffff/facebook-new.png" alt="Facebook Logo" class="social-logo" />
                    </a>
                    <a href="https://instagram.com" class="social-icon" aria-label="Instagram">
                        <img src="https://img.icons8.com/ios-filled/50/ffffff/instagram-new.png" alt="Instagram Logo" class="social-logo" />
                    </a>
                    <a href="https://x.com" class="social-icon" aria-label="X">
                        <img src="https://img.icons8.com/ios-filled/50/ffffff/x.png" alt="X Logo" class="social-logo" />
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>Skyline Coffee Shop - Where Every Sip Tells a Story</p>
            <p>&copy; 2025 Skyline Coffee Shop. All rights reserved.</p>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const logoutLink = document.querySelector(".logout1 a");
            if (logoutLink) {
                logoutLink.addEventListener("click", function(e) {
                    if (!confirm("Are you sure you want to logout?")) {
                        e.preventDefault();
                    }
                });
            }


            const form = document.querySelector('form[method="post"]');
            if (form) {
                form.addEventListener("submit", function(e) {
                    const emailInput = form.querySelector('input[name="newsletter_email"]');
                    const val = (emailInput.value || "").trim();
                    const errSpan = document.getElementById("newsletterEmailErrId");
                    errSpan.textContent = "";
                    if (!val) {
                        e.preventDefault();
                        errSpan.textContent = "Email is required";
                    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                        e.preventDefault();
                        errSpan.textContent = "Invalid email format";
                    }
                });
            }
        });
    </script>
</body>

</html>