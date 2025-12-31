<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📚 Library Management System</h1>
        
        <!-- Add Book Form -->
        <div class="form-section">
            <h2>Add New Book</h2><br>
            <form action="add_book.php" method="post">

                <div class="form-group">
                    <label>Book Title:</label><br>
                    <input type="text" name="title" required>

                </div>
                <div class="form-group">
                    <label>Author:</label><br>
                    <input type="text" name="author" required>
                </div>
                <div class="form-group">
                    <label>Category:</label><br>
                    <input type="text" name="category" required>
                </div>
                <div class="form-group">
                    <label>Quantity:</label><br>    
                    <input type="number" name="quantity" min="1" required>
                </div>
                <button type="submit" class="btn btn-primary">Add Book</button>
            </form>
        </div>

        <!-- Search Section -->
        <div class="search-section">
            <h2>Search Books</h2>
            <form action="index.php" method="get">
                <div class="form-group">
                    <label>Search by Category:</label>
                    <input type="text" name="search" placeholder="Enter category...">
                    <button type="submit" class="btn btn-secondary">Search</button>
                    <a href="index.php" class="btn btn-link">Clear</a>
                </div>
            </form>
        </div>

        <!-- Book List -->
        <div class="book-list">
            <h2>Book Inventory</h2>
            <?php
            include 'db.php';
            
            // Handle search
            if (isset($_GET['search']) && !empty($_GET['search'])) {
                $search = mysqli_real_escape_string($conn, $_GET['search']);
                $sql = "SELECT * FROM books WHERE category LIKE '%$search%'";
                echo "<p class='search-info'>Showing results for category: <strong>$search</strong></p>";
            } else {
                $sql = "SELECT * FROM books";
            }
            
            $result = mysqli_query($conn, $sql);
            
            if (mysqli_num_rows($result) > 0) {
                echo '<table>';
                echo '<thead>';
                echo '<tr>';
                echo '<th>ID</th>';
                echo '<th>Title</th>';
                echo '<th>Author</th>';
                echo '<th>Category</th>';
                echo '<th>Quantity</th>';
                echo '<th>Action</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<tr>';
                    echo '<td>' . $row['id'] . '</td>';
                    echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['author']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['category']) . '</td>';
                    echo '<td>' . $row['quantity'] . '</td>';
                    echo '<td>';
                    echo '<a href="delete_book.php?id=' . $row['id'] . '" class="btn btn-danger" onclick="return confirm(\'Are you sure you want to delete this book?\')">Delete</a>';
                    echo '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody>';
                echo '</table>';
            } else {
                echo '<p class="no-books">No books found in the library.</p>';
            }
            
            mysqli_close($conn);
            ?>
        </div>
    </div>
</body>
</html>
