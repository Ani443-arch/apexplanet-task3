<?php
include 'config.php';
session_start();

// Pagination setup
$limit = 5; // posts per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search functionality
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT * FROM posts WHERE title LIKE '%$search%' OR content LIKE '%$search%' ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
    $countQuery = "SELECT COUNT(*) as total FROM posts WHERE title LIKE '%$search%' OR content LIKE '%$search%'";
} else {
    $query = "SELECT * FROM posts ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
    $countQuery = "SELECT COUNT(*) as total FROM posts";
}

$result = mysqli_query($conn, $query);
$countResult = mysqli_query($conn, $countQuery);
$totalPosts = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalPosts / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Blog Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">📝 My Blog</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['username'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="create.php">➕ Create Post</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-danger" href="logout.php">🚪 Logout (<?php echo $_SESSION['username']; ?>)</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="login.php">🔑 Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="register.php">📝 Register</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Search Bar -->
<div class="container mt-4">
  <form method="GET" class="d-flex mb-3">
    <input type="text" name="search" class="form-control me-2" placeholder="Search posts..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit" class="btn btn-primary">🔍 Search</button>
  </form>
</div>

<!-- Blog Posts -->
<div class="container">
  <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="card mb-3 shadow-sm">
      <div class="card-body">
        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        <p><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 200))); ?>...</p>
        <small class="text-muted">Posted on <?php echo $row['created_at']; ?></small>
        <div class="mt-2">
          <?php if (isset($_SESSION['username'])): ?>
            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">✏ Edit</a>
            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">🗑 Delete</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endwhile; ?>
</div>

<!-- Pagination -->
<div class="container my-4">
  <nav>
    <ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
          <a class="page-link" href="index.php?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search); ?>"><?php echo $i; ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>

</body>
</html>
