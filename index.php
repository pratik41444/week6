<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>📚 Library Management System</h2>

<!-- Add Book Form -->
<form action="add_book.php" method="post">
    <input type="text" name="title" placeholder="Book Title" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <button type="submit">Add Book</button>
</form>

<!-- Search by Category -->
<form method="get">
    <input type="text" name="search" placeholder="Search by category">
    <button type="submit">Search</button>
</form>

<!-- Book Table -->
<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>

<?php
$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM books";
if ($search != '') {
    $sql .= " WHERE category LIKE '%$search%'";
}

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['book_id']}</td>
        <td>{$row['title']}</td>
        <td>{$row['author']}</td>
        <td>{$row['category']}</td>
        <td>{$row['quantity']}</td>
        <td>
            <a href='delete_book.php?id={$row['book_id']}' onclick='return confirm(\"Delete this book?\")'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

</body>
</html>
