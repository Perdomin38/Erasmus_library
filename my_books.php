<?php
session_name('erasmus_session');
session_start();

// Redirect to login if the user is not authenticated
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Conexión centralizada a la base de datos
require_once 'config/config.php';
$current_user_id = $_SESSION['user_id'];

// ==========================================
// RETURN LOGIC
// ==========================================
if(isset($_POST['return_loan_id']) && isset($_POST['return_item_id'])) {
    
    // Secure inputs against SQL Injection
    $loan_id = mysqli_real_escape_string($link, $_POST['return_loan_id']);
    $item_id = mysqli_real_escape_string($link, $_POST['return_item_id']);

    // 1. Mark the loan as returned
    mysqli_query($link, "UPDATE loans SET return_date = CURDATE() WHERE id = '$loan_id' AND user_id = '$current_user_id'");

    // 2. Increase the book's stock by 1
    mysqli_query($link, "UPDATE items SET stock = stock + 1 WHERE id = '$item_id'");

    $return_success = "Book successfully returned! Thank you.";
}
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <title>Erasmus Library - My Books</title>
    <link href="assets/styles.css?v=6" rel="stylesheet" type="text/css">
</head>
<body>

    <div class="navbar">
        <div class="logo">Erasmus Student Library</div>
        <div class="user-controls">
            <span>Welcome, <b><?php echo htmlspecialchars($_SESSION['email']); ?></b></span>
            <a href="index.php" class="btn-register" style="margin-left: 15px;">Back to Catalog</a>
        </div>
    </div>

    <div class="main-container" style="flex-direction: column; max-width: 1000px;">
        <h1 style="color: #2E8B57; border-bottom: 2px solid #eaeaea; padding-bottom: 10px;">My Borrowed Books</h1>
        <p>Here you can manage the books you are currently reading. Please return them when you are finished.</p>

        <?php if(isset($return_success)) echo "<div class='alert-success'>$return_success</div>"; ?>

        <div class="grid" style="margin-top: 20px;">
            <?php
            // ==========================================
            // FETCH BORROWED BOOKS
            // ==========================================
            $sql_my_books = "SELECT loans.id AS loan_id, items.id AS item_id, items.title, items.cover_url, 
                             loans.borrow_date, 
                             DATE_ADD(loans.borrow_date, INTERVAL 45 DAY) AS due_date 
                             FROM loans 
                             JOIN items ON loans.item_id = items.id 
                             WHERE loans.user_id = '$current_user_id' AND loans.return_date IS NULL";
            
            $result_my_books = mysqli_query($link, $sql_my_books);

            if(mysqli_num_rows($result_my_books) == 0) {
                echo "<p style='color: #888; font-size: 18px;'>You don't have any books borrowed right now.</p>";
            }

            // RENDER CARDS
            while ($book = mysqli_fetch_assoc($result_my_books)) {
                echo "<div class='card'>";
                
                if ($book['cover_url'] != NULL && $book['cover_url'] != "") {
                    echo "<img src='" . htmlspecialchars($book['cover_url']) . "' class='book-cover-img' alt='Book Cover'>";
                } else {
                    echo "<div class='book-cover'>📖</div>";
                }

                echo "<h4 class='book-title'>" . htmlspecialchars($book['title']) . "</h4>";
                echo "<p class='book-genre' style='color: #e67e22;'><b>Due date: " . htmlspecialchars($book['due_date']) . "</b></p>";
                echo "<p class='book-genre' style='font-size: 11px;'>Borrowed on: " . htmlspecialchars($book['borrow_date']) . "</p>";

                echo "<form action='my_books.php' method='post' style='margin: 0;'>
                        <input type='hidden' name='return_loan_id' value='" . htmlspecialchars($book['loan_id']) . "'>
                        <input type='hidden' name='return_item_id' value='" . htmlspecialchars($book['item_id']) . "'>
                        <input type='submit' class='btn-register' value='Return Book' style='width: 100%; cursor: pointer;'>
                      </form>";
                
                echo "</div>"; 
            }
            
            mysqli_free_result($result_my_books);
            mysqli_close($link);
            ?>
        </div>
    </div>

</body>
</html>