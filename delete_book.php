<?php
include 'db.php';

if (isset($_GET['id'])) {
    $book_id = (int)$_GET['id'];
    
    // Delete book from database
    $sql = "DELETE FROM books WHERE id = $book_id";
    
    if (mysqli_query($conn, $sql)) {
        header('Location: index.php?msg=Book deleted successfully');
    } else {
        header('Location: index.php?error=Failed to delete book');
    }
    
    mysqli_close($conn);
} else {
    header('Location: index.php');
}
?>
