<?php

session_start();

function h($s)
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}


if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf'];


$defaults = [
    'user_id'     => '10001',
    'placed_on'   => '2025-09-01',
    'name'        => 'Alice Baker',
    'email'       => 'alicebaker07@gmail.com',
    'phone'       => '+44-2589361212',
    'address'     => 'Flat 12/C, Orion Block/Eastern Chapel, 5200',
    'total_order' => '2',
    'total_price' => '22',
    'status'      => '',
];

$data   = $defaults;
$errors = [];
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        $errors['form'] = "Security check failed. Please reload the page.";
    } else {

        foreach ($defaults as $k => $_) {
            $data[$k] = isset($_POST[$k]) ? trim((string)$_POST[$k]) : '';
        }


        if ($data['user_id'] === '' || !preg_match('/^\d{1,10}$/', $data['user_id'])) {
            $errors['user_id'] = "User ID must be 1–10 digits.";
        }

        if ($data['placed_on'] === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['placed_on'])) {
            $errors['placed_on'] = "Please pick a valid date.";
        } else {
            [$y, $m, $d] = array_map('intval', explode('-', $data['placed_on']));
            if (!checkdate($m, $d, $y)) $errors['placed_on'] = "Invalid calendar date.";
        }

        if ($data['name'] === '' || mb_strlen($data['name']) < 2) {
            $errors['name'] = "Name is required.";
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Enter a valid email.";
        }


        if ($data['phone'] !== '' && !preg_match('/^\+?[0-9][0-9\-\s]{6,}$/', $data['phone'])) {
            $errors['phone'] = "Enter a valid phone number.";
        }

        if ($data['address'] === '' || mb_strlen($data['address']) < 5) {
            $errors['address'] = "Address is required.";
        }

        if ($data['total_order'] === '' || !ctype_digit($data['total_order'])) {
            $errors['total_order'] = "Total Order must be a whole number.";
        }

        if (!is_numeric($data['total_price']) || $data['total_price'] < 0) {
            $errors['total_price'] = "Total Price must be a non-negative number.";
        }

        $valid_statuses = [
            'Pending',
            'Processing',
            'Packed',
            'Out for Delivery',
            'Delivered',
            'Cancelled',
            'Returned'
        ];
        if ($data['status'] === '' || !in_array($data['status'], $valid_statuses, true)) {
            $errors['status'] = "Please select a valid status.";
        }


        if (!$errors) {

            $success_msg = "Order updated successfully.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Order Edit</title>
    <link rel="stylesheet" href="../css/dashedit.css" />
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

        <h2 class="title">Order Details</h2>

        <?php if (!empty($errors['form'])): ?>
            <div class="form-error"><?php echo h($errors['form']); ?></div>
        <?php elseif ($success_msg): ?>
            <div class="success"><?php echo h($success_msg); ?></div>
        <?php endif; ?>

        <form class="card" action="" method="post" novalidate>
            <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>" />

            <div class="grid">
                <div>
                    <label for="user_id">User ID</label>
                    <input id="user_id" name="user_id" type="text" value="<?php echo h($data['user_id']); ?>" required>
                    <?php if (!empty($errors['user_id'])): ?><div class="error"><?php echo h($errors['user_id']); ?></div><?php endif; ?>
                </div>

                <div>
                    <label for="placed_on">Placed On</label>
                    <input id="placed_on" name="placed_on" type="date" value="<?php echo h($data['placed_on']); ?>" required>
                    <?php if (!empty($errors['placed_on'])): ?><div class="error"><?php echo h($errors['placed_on']); ?></div><?php endif; ?>
                </div>

                <div>
                    <label for="name">Name</label>
                    <input id="name" name="name" type="text" value="<?php echo h($data['name']); ?>" required>
                    <?php if (!empty($errors['name'])): ?><div class="error"><?php echo h($errors['name']); ?></div><?php endif; ?>
                </div>

                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="<?php echo h($data['email']); ?>" required>
                    <?php if (!empty($errors['email'])): ?><div class="error"><?php echo h($errors['email']); ?></div><?php endif; ?>
                </div>

                <div>
                    <label for="phone">Number</label>
                    <input id="phone" name="phone" type="tel" value="<?php echo h($data['phone']); ?>" placeholder="+Country-XXXXXXXXXX">
                    <?php if (!empty($errors['phone'])): ?><div class="error"><?php echo h($errors['phone']); ?></div><?php endif; ?>
                </div>

                <div class="full">
                    <label for="address">Address</label>
                    <textarea id="address" name="address"><?php echo h($data['address']); ?></textarea>
                    <?php if (!empty($errors['address'])): ?><div class="error"><?php echo h($errors['address']); ?></div><?php endif; ?>
                </div>

                <div>
                    <label for="total_order">Total Order</label>
                    <input id="total_order" name="total_order" type="number" min="0" value="<?php echo h($data['total_order']); ?>">
                    <?php if (!empty($errors['total_order'])): ?><div class="error"><?php echo h($errors['total_order']); ?></div><?php endif; ?>
                </div>

                <div>
                    <label for="total_price">Total Price</label>
                    <div class="money">
                        <span>$</span>
                        <input id="total_price" name="total_price" type="number" min="0" step="0.01" value="<?php echo h($data['total_price']); ?>">
                    </div>
                    <?php if (!empty($errors['total_price'])): ?><div class="error"><?php echo h($errors['total_price']); ?></div><?php endif; ?>
                </div>

                <div class="full">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <?php
                        $opts = ['', 'Pending', 'Processing', 'Packed', 'Out for Delivery', 'Delivered', 'Cancelled', 'Returned'];
                        $labels = ['Select Status', 'Pending', 'Processing', 'Packed', 'Out for Delivery', 'Delivered', 'Cancelled', 'Returned'];
                        foreach ($opts as $i => $val) {
                            $v = $val;
                            $label = $labels[$i];
                            $sel = ($v !== '' && $data['status'] === $v) ? 'selected' : '';
                            if ($v === '') {
                                echo '<option value="" disabled ' . ($data['status'] === '' ? 'selected' : '') . '>' . $label . '</option>';
                            } else {
                                echo '<option value="' . h($v) . '" ' . $sel . '>' . h($label) . '</option>';
                            }
                        }
                        ?>
                    </select>
                    <?php if (!empty($errors['status'])): ?><div class="error"><?php echo h($errors['status']); ?></div><?php endif; ?>
                </div>
            </div>

            <div class="btns">

                <button class="btn edit" type="submit" name="update_order" value="1">Update</button>


                <button class="btn delete" type="button" onclick="
        if(confirm('Delete this order?')){
          
          alert('Delete action here');
        }">Delete</button>
            </div>
        </form>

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
                    <form method="post" action="#">
                        <input type="email" placeholder="Enter your email" class="newsletter-input" name="newsletter_email" />
                        <button class="btn newsletter-btn" type="submit">Subscribe</button>
                    </form>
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
                            <img src="https://img.icons8.com/ios-filled/50/ffffff/x.png" class="social-logo" alt="X Logo" />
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
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('form.card');
            if (!form) return;

            const $ = (id) => form.querySelector('#' + id);


            const ensureErrorEl = (el) => {
                const container = el.closest('.money') || el;
                let next = container.nextElementSibling;
                if (next && next.classList.contains('error')) return next;
                const div = document.createElement('div');
                div.className = 'error js-error';
                container.insertAdjacentElement('afterend', div);
                return div;
            };
            const clearJsErrors = () => form.querySelectorAll('.js-error').forEach(n => n.remove());


            const validators = {
                user_id: (v) => /^\d{1,10}$/.test(v) ? '' : 'User ID must be 1–10 digits.',
                placed_on: (v) => {
                    if (!v) return 'Please pick a valid date.';
                    const d = new Date(v + 'T00:00:00');
                    if (isNaN(d)) return 'Invalid calendar date.';
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    if (d > today) return 'Date cannot be in the future.';
                    return '';
                },
                name: (v) => v.trim().length >= 2 ? '' : 'Name is required.',
                email: (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? '' : 'Enter a valid email.',
                phone: (v) => (v === '' || /^\+?[0-9][0-9\-\s]{6,}$/.test(v)) ? '' : 'Enter a valid phone number.',
                address: (v) => v.trim().length >= 5 ? '' : 'Address is required.',
                total_order: (v) => /^\d+$/.test(v) ? '' : 'Total Order must be a whole number.',
                total_price: (v) => (v !== '' && !isNaN(v) && Number(v) >= 0) ? '' : 'Total Price must be a non-negative number.',
                status: (v) => v !== '' ? '' : 'Please select a valid status.'
            };


            const phone = $('phone');
            if (phone) phone.addEventListener('input', () => {
                phone.value = phone.value.replace(/[^0-9+\-\s]/g, '');
            });

            const price = $('total_price');
            if (price) price.addEventListener('blur', () => {
                if (price.value !== '' && !isNaN(price.value)) price.value = (+price.value).toFixed(2);
            });


            const placedOn = $('placed_on');
            if (placedOn) {
                const todayStr = new Date().toISOString().slice(0, 10);
                placedOn.setAttribute('max', todayStr);
            }


            let dirty = false,
                submitting = false;
            form.addEventListener('input', () => {
                dirty = true;
            });
            window.addEventListener('beforeunload', (e) => {
                if (dirty && !submitting) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });


            form.addEventListener('submit', (e) => {
                clearJsErrors();
                let firstErrorEl = null;
                const ids = ['user_id', 'placed_on', 'name', 'email', 'phone', 'address', 'total_order', 'total_price', 'status'];

                ids.forEach(id => {
                    const el = $(id);
                    if (!el) return;
                    const val = el.value.trim();
                    const msg = validators[id](val);
                    if (msg) {
                        const errEl = ensureErrorEl(el);
                        errEl.textContent = msg;
                        if (!firstErrorEl) firstErrorEl = el;
                    }
                });

                if (firstErrorEl) {
                    e.preventDefault();
                    firstErrorEl.focus({
                        preventScroll: true
                    });
                    firstErrorEl.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    return;
                }


                submitting = true;
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Saving...';
                }
            });


            const newsFormBtn = document.querySelector('.newsletter-btn');
            if (newsFormBtn) {
                const newsForm = newsFormBtn.closest('form');
                newsForm?.addEventListener('submit', (e) => {
                    const input = newsForm.querySelector('input[name="newsletter_email"]');
                    const email = (input?.value || '').trim();
                    const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
                    if (!ok) {
                        e.preventDefault();
                        alert('Please enter a valid email!');
                        input?.focus();
                    }
                });
            }
        });
    </script>


</body>

</html>