<?php

$name = $category = $price = $details = "";
$name_err = $category_err = $price_err = $details_err = $image_err = "";
$success_msg = "";

$allowed_categories = ["smoothies", "ice-cream", "chocolate", "sandwiches"];


function clean($v)
{
    return trim($v ?? "");
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_product"])) {


    $name = clean($_POST["name"] ?? "");
    if ($name === "") {
        $name_err = "Please enter product name.";
    } elseif (mb_strlen($name) > 100) {
        $name_err = "Name must be 100 characters or fewer.";
    }


    $category = clean($_POST["category"] ?? "");
    if ($category === "") {
        $category_err = "Please select a category.";
    } elseif (!in_array($category, $allowed_categories, true)) {
        $category_err = "Invalid category selected.";
    }


    $price = clean($_POST["price"] ?? "");
    if ($price === "") {
        $price_err = "Please enter product price.";
    } elseif (!preg_match('/^\d+(\.\d{1,2})?$/', $price)) {
        $price_err = "Price must be a number (up to 2 decimals).";
    } elseif ((float)$price < 0) {
        $price_err = "Price cannot be negative.";
    }


    $details = clean($_POST["details"] ?? "");
    if ($details === "") {
        $details_err = "Please enter product details.";
    } elseif (mb_strlen($details) < 5) {
        $details_err = "Details must be at least 5 characters.";
    } elseif (mb_strlen($details) > 1000) {
        $details_err = "Details must be 1000 characters or fewer.";
    }

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
            $image_err = "Image upload failed. Please try again.";
        } else {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $_FILES["image"]["tmp_name"]);
            finfo_close($finfo);

            $allowed_mime = ["image/jpeg" => "jpg", "image/png" => "png", "image/jpg" => "jpg"];
            if (!isset($allowed_mime[$mime])) {
                $image_err = "Only JPG/PNG images are allowed.";
            } elseif ($_FILES["image"]["size"] > 2_000_000) {
                $image_err = "Image must be 2MB or smaller.";
            }
        }
    }


    if ($name_err === "" && $category_err === "" && $price_err === "" && $details_err === "" && $image_err === "") {
        $success_msg = "Product added successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="../css/adminproduct.css">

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

        <h2 class="middletitle">ADD PRODUCTS</h2>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" class="product-form" enctype="multipart/form-data" novalidate>
            <div class="form-row">
                <div class="inputBox">
                    <label class="label" for="name">Product Name</label>
                    <input id="name" type="text" name="name" class="box" placeholder="enter product name" value="<?php echo htmlspecialchars($name); ?>">
                    <p style="color:red;margin:6px 0;"><?php echo htmlspecialchars($name_err); ?></p>
                </div>

                <div class="inputBox">
                    <label class="label" for="category">Category</label>
                    <select id="category" name="category" class="box">
                        <option value="" <?php echo $category === "" ? "selected" : ""; ?> disabled>select category</option>
                        <option value="smoothies" <?php echo $category === "smoothies" ? "selected" : ""; ?>>Smoothies</option>
                        <option value="ice-cream" <?php echo $category === "ice-cream" ? "selected" : ""; ?>>Ice-Cream</option>
                        <option value="chocolate" <?php echo $category === "chocolate" ? "selected" : ""; ?>>Chocolate</option>
                        <option value="sandwiches" <?php echo $category === "sandwiches" ? "selected" : ""; ?>>Sandwiches</option>
                    </select>
                    <p style="color:red;margin:6px 0;"><?php echo htmlspecialchars($category_err); ?></p>
                </div>
            </div>

            <div class="form-row">
                <div class="inputBox">
                    <label class="label" for="price">Price</label>
                    <input id="price" type="number" min="0" step="0.01" name="price" class="box" placeholder="enter product price" value="<?php echo htmlspecialchars($price); ?>">
                    <p style="color:red;margin:6px 0;"><?php echo htmlspecialchars($price_err); ?></p>
                </div>

                <div class="inputBox">
                    <label class="label" for="image">Image</label>
                    <input id="image" type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png">
                    <p style="color:red;margin:6px 0;"><?php echo htmlspecialchars($image_err); ?></p>
                </div>
            </div>

            <div class="inputBox full">
                <label class="label" for="details">Details</label>
                <textarea id="details" name="details" class="box textarea" placeholder="enter product details" rows="8"><?php echo htmlspecialchars($details); ?></textarea>
                <p style="color:red;margin:6px 0;"><?php echo htmlspecialchars($details_err); ?></p>
            </div>


            <div class="form-buttons">
                <input type="submit" class="btn" value="Add Product" name="add_product">
                <input type="reset" class="btn" value="Reset">
            </div>

            <?php if (!empty($success_msg)): ?>
                <p style="color:green;font-weight:700;margin-top:10px;"><?php echo htmlspecialchars($success_msg); ?></p>
            <?php endif; ?>
        </form>

        <h2 class="middletitle">PRODUCTS VIEW</h2>


        <section class="products-grid">

            <?php

            $products = [
                ["name" => "Coffee", "price" => 8, "image" => "../Images/coffee.png", "description" => "Best coffee"],
                ["name" => "Tea", "price" => 5, "image" => "../Images/Tea.png", "description" => "Best tea"],
                ["name" => "Latte", "price" => 12, "image" => "../Images/Latte.png", "description" => "Best latte"],
                ["name" => "Croissant", "price" => 5, "image" => "../Images/Croissant.png", "description" => "Best croissant"],
                ["name" => "Cookie", "price" => 3, "image" => "../Images/cookies.jpg", "description" => "Best cookies"],
                ["name" => "Hot Chocolate", "price" => 10, "image" => "../Images/hotchocolate.jpg", "description" => "Best chocolate"]
            ];
            foreach ($products as $product):
            ?>
                <article class="product-card">
                    <span class="price-tag">$<?= $product['price']; ?>/-</span>
                    <img src="<?= $product['image']; ?>" alt="<?= $product['name']; ?>" class="prod-img">
                    <h3 class="prod-title"><?= $product['name']; ?></h3>
                    <p class="prod-desc"><?= $product['description']; ?></p>
                    <div class="btn-cc">
                        <button type="button" class="middletotal" onclick="location.href='../php/dashupdate.php'">Update</button>
                        <button class="middleorder">Delete</button>
                    </div>
                </article>
            <?php endforeach; ?>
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
                    <p>We are passionate about serving the finest coffee, crafted with love and expertise. Join us for a unique coffee experience!</p>
                </div>
                <div class="footer-section">
                    <h3>Newsletter</h3>
                    <p>Subscribe for exclusive offers!</p>
                    <input type="email" placeholder="Enter your email" class="newsletter-input" />
                    <button class="btn newsletter-btn">Subscribe</button>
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
                            <img src="https://img.icons8.com/ios-filled/50/ffffff/x.png" class="social-logo" alt="X" />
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
                        e.preventDefault();
                    }
                });
            }


            const formBtn = document.querySelector(".newsletter-btn");
            formBtn.addEventListener("click", function() {
                const email = document.querySelector(".newsletter-input").value.trim();
                if (!email) {
                    alert("Please enter your email!");
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    alert("Please enter a valid email!");
                } else {
                    alert("Thank you for subscribing, " + email + "!");
                }
            });

            const productForm = document.querySelector(".product-form");
            if (productForm) {
                productForm.addEventListener("submit", function(e) {
                    const name = document.querySelector("input[name='name']").value.trim();
                    const price = document.querySelector("input[name='price']").value.trim();
                    const details = document.querySelector("textarea[name='details']").value.trim();

                    if (!name) {
                        alert("Product name is required.");
                        e.preventDefault();
                        return;
                    }

                    if (!price || isNaN(price) || parseFloat(price) <= 0) {
                        alert("Please enter a valid price.");
                        e.preventDefault();
                        return;
                    }

                    if (details.length < 5) {
                        alert("Details must be at least 5 characters.");
                        e.preventDefault();
                        return;
                    }
                });
            }


            const deleteButtons = document.querySelectorAll(".middleorder");
            deleteButtons.forEach(button => {
                button.addEventListener("click", function(e) {
                    if (!confirm("Are you sure you want to delete this product?")) {
                        e.preventDefault();
                    }
                });
            });


            const resetButton = document.querySelector("input[type='reset']");
            if (resetButton) {
                resetButton.addEventListener("click", function() {
                    if (!confirm("Are you sure you want to reset the form?")) {
                        return false;
                    }
                });
            }
        });
    </script>



</body>

</html>