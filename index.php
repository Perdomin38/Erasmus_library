<?php
session_name('erasmus_session');
session_start();

// Database connection
require_once 'config/config.php';

// ==========================================
// 1. MAINTENANCE: AUTOMATIC RETURN (45 DAYS)
// ==========================================
// Find overdue loans (more than 45 days) that haven't been returned
$sql_overdue = "SELECT id, item_id FROM loans WHERE return_date IS NULL AND DATEDIFF(CURDATE(), borrow_date) > 45";
$result_overdue = mysqli_query($link, $sql_overdue);

while($loan = mysqli_fetch_assoc($result_overdue)) {
    $loan_id = $loan['id'];
    $item_id = $loan['item_id'];

    // Automatically return the book and restore stock
    mysqli_query($link, "UPDATE loans SET return_date = CURDATE() WHERE id = '$loan_id'");
    mysqli_query($link, "UPDATE items SET stock = stock + 1 WHERE id = '$item_id'");
}

// ==========================================
// 2. USER AUTHENTICATION (LOGIN)
// ==========================================
if(isset($_POST['email']) && isset($_POST['pwd'])) {
    $email = mysqli_real_escape_string($link, $_POST['email']); 
    $password = mysqli_real_escape_string($link, $_POST['pwd']);

    $sql_login = "SELECT * FROM users WHERE email = '$email' AND pwd = '$password'";
    $result_login = mysqli_query($link, $sql_login);

    if ($user_row = mysqli_fetch_assoc($result_login)) {
        $_SESSION['logged_in'] = true;
        $_SESSION['email'] = $user_row['email']; 
        $_SESSION['role'] = $user_row['role'];
        $_SESSION['user_id'] = $user_row['id'];
    } else {
        $login_error = "Invalid email or password. Please try again.";
    }
    mysqli_free_result($result_login);
}

// ==========================================
// 3. BORROW LOGIC (Business Rules & Stock)
// ==========================================
if(isset($_POST['borrow_item_id']) && isset($_SESSION['user_id'])) {
    $item_to_borrow = mysqli_real_escape_string($link, $_POST['borrow_item_id']);
    $current_user_id = $_SESSION['user_id'];
    
    // Business Rule 1: Check if the user already has an active loan for this book
    $check_duplicate = "SELECT id FROM loans WHERE user_id='$current_user_id' AND item_id='$item_to_borrow' AND return_date IS NULL";
    $result_duplicate = mysqli_query($link, $check_duplicate);

    if(mysqli_num_rows($result_duplicate) > 0) {
        $borrow_error = "You already have a copy of this book. Please return it before borrowing another.";
    } else {
        // Business Rule 2: Check stock availability
        $check_stock = "SELECT stock FROM items WHERE id='$item_to_borrow'";
        $result_stock = mysqli_query($link, $check_stock);
        
        if($row_stock = mysqli_fetch_assoc($result_stock)) {
            if($row_stock['stock'] > 0) {
                // Deduct stock by 1
                mysqli_query($link, "UPDATE items SET stock = stock - 1 WHERE id='$item_to_borrow'");
                
                // Record the transaction
                mysqli_query($link, "INSERT INTO loans (user_id, item_id, borrow_date) VALUES ('$current_user_id', '$item_to_borrow', CURDATE())");

                $borrow_success = "Item successfully borrowed! It has been added to your account.";
            } else {
                $borrow_error = "Sorry, this item is out of stock.";
            }
        }
    }
}

// Session state boolean
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <title>Student Library - Catalog</title>
    <link href="assets/styles.css?v=8" rel="stylesheet" type="text/css">
    <script>
        // Redirect unauthorized users trying to borrow
        function requireLogin() {
            window.alert("Authentication required! Please log in to borrow books.");
            window.location.href = "login.php";
            return false;
        }
    </script>
</head>
<body>

    <div class="navbar">
        <div class="logo">Student Library</div>
        <div class="nav-links">
            <a href="index.php">All Books</a>
            <a href="index.php?genre=Fiction">Fiction</a>
            <a href="index.php?genre=Technology">Technology</a>
            <a href="index.php?genre=Languages">Languages</a>
            <a href="index.php?genre=History">History</a>
            <a href="index.php?genre=Science">Science</a>
            <a href="index.php?genre=Lifestyle">Lifestyle</a>
        </div>
        
        <div class="user-controls">
            <?php if($is_logged_in): ?>
                <span>Welcome, <b><?php echo htmlspecialchars($_SESSION['email']); ?></b></span>
                
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin.php" style="margin-left: 15px; color: #d9534f; font-weight: bold; text-decoration: none;">[Admin Panel]</a>
                <?php endif; ?>

                <a href="my_books.php" style="margin-left: 15px; color: #2E8B57; font-weight: bold; text-decoration: none;">My Books</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Login</a>
                <a href="register.php" class="btn-register">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="main-container">
        
        <div class="sidebar">
            <h3>Filters</h3>
            
            <h4 style="margin-bottom: 5px; color: #555;">Availability</h4>
            <ul class="sidebar-list">
                <li><a href="index.php?filter=available" class="<?php if(isset($_GET['filter']) && $_GET['filter'] == 'available') echo 'active'; ?>">In Stock Only</a></li>
            </ul>

            <h4 style="margin-bottom: 5px; color: #555;">Collections</h4>
            <ul class="sidebar-list">
                <li><a href="index.php?tag=Bestseller" class="<?php if(isset($_GET['tag']) && $_GET['tag'] == 'Bestseller') echo 'active'; ?>">Bestsellers</a></li>
                <li><a href="index.php?tag=Classic" class="<?php if(isset($_GET['tag']) && $_GET['tag'] == 'Classic') echo 'active'; ?>">Classics</a></li>
                <li><a href="index.php?tag=New" class="<?php if(isset($_GET['tag']) && $_GET['tag'] == 'New') echo 'active'; ?>">New Arrivals</a></li>
                <li><a href="index.php?tag=Essential" class="<?php if(isset($_GET['tag']) && $_GET['tag'] == 'Essential') echo 'active'; ?>">Essentials</a></li>
            </ul>
            
            <div style="margin-top: 20px;">
                <a href="index.php" class="btn-register" style="display: block; text-align: center;">Clear Filters</a>
            </div>
        </div>

        <div class="catalog">
            
            <?php if(isset($borrow_success)) echo "<div class='alert-success'>$borrow_success</div>"; ?>
            <?php if(isset($borrow_error)) echo "<div class='alert-success' style='color: red; border-color: red; background-color: #ffe6e6;'>$borrow_error</div>"; ?>
            <?php if(isset($login_error)) echo "<div class='alert-success' style='color: red; border-color: red; background-color: #ffe6e6;'>$login_error</div>"; ?>
            
            <div class="grid">
                <?php
                // ==========================================
                // 4. DYNAMIC CATALOG QUERY
                // ==========================================
                $sql_items = "SELECT * FROM items WHERE 1=1";

                // Navbar Genre Filter
                if (isset($_GET['genre'])) {
                    $genre = mysqli_real_escape_string($link, $_GET['genre']);
                    $sql_items .= " AND genre = '$genre'";
                }

                // Sidebar Tags Filter
                if (isset($_GET['tag'])) {
                    $tag = mysqli_real_escape_string($link, $_GET['tag']);
                    $sql_items .= " AND tag = '$tag'";
                }

                // Sidebar Availability Filter
                if (isset($_GET['filter']) && $_GET['filter'] == 'available') {
                    $sql_items .= " AND stock > 0";
                }

                $result_items = mysqli_query($link, $sql_items);

                if(mysqli_num_rows($result_items) == 0) {
                    echo "<p style='grid-column: 1 / -1; text-align: center; color: #888; font-size: 18px;'>No books found matching your criteria.</p>";
                }

                // RENDER CARDS
                while ($item = mysqli_fetch_assoc($result_items)) {
                    echo "<div class='card'>";
                    
                    if($item['tag'] != NULL) {
                        echo "<span class='badge'>" . htmlspecialchars($item['tag']) . "</span>";
                    }

                    if ($item['cover_url'] != NULL && $item['cover_url'] != "") {
                        echo "<img src='" . htmlspecialchars($item['cover_url']) . "' class='book-cover-img' alt='Book Cover'>";
                    } else {
                        echo "<div class='book-cover'>📖</div>";
                    }
                    
                    echo "<h4 class='book-title'>" . htmlspecialchars($item['title']) . "</h4>";
                    echo "<p class='book-genre'>" . htmlspecialchars($item['genre']) . "</p>";
                    echo "<p style='font-size: 12px; color: #555; margin-bottom: 10px;'>Copies available: <b>" . $item['stock'] . "</b></p>";

                    if ($item['stock'] > 0) {
                        if($is_logged_in) {
                            echo "<form action='index.php' method='post' style='margin: 0;'>
                                    <input type='hidden' name='borrow_item_id' value='" . $item['id'] . "'>
                                    <input type='submit' class='btn-borrow' value='Borrow'>
                                  </form>";
                        } else {
                            echo "<button class='btn-borrow' onclick='return requireLogin()'>Borrow</button>";
                        }
                    } else {
                        echo "<button class='btn-disabled' disabled>Out of Stock</button>";
                    }
                    echo "</div>"; 
                }
                
                mysqli_free_result($result_items);
                mysqli_close($link);
                ?>
            </div>
        </div>
    </div>

</body>
</html>