<?php
if(!session_status() === PHP_SESSION_NONE){
session_start();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blogsy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <style>
    .navbar {
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    .navbar-brand {
      font-weight: 600;
      font-size: 1.4rem;
      letter-spacing: 1px;
    }
    .nav-link {
      color: #ddd !important;
      transition: 0.3s;
    }
    .nav-link:hover {
      color: #fff !important;
      text-decoration: underline;
    }
    .btn-outline-success {
      border-color: #28a745;
      color: #28a745;
      transition: all 0.3s;
    }
    .btn-outline-success:hover {
      background-color: #28a745;
      color: white;
    }
    .navbar-center {
      flex: 1;
      display: flex;
      justify-content: center;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">📝 Blogsy</a>
    <a class="nav-link" href="feed.php">Feed</a>
    
    <?php if(isset($_SESSION['Username'])) { ?> 

    <a class="nav-link" href="myPost.php">My Posts</a>
    <a class="nav-link" href="createPost.php">Create Post</a>
    
    <?php } ?>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <div class="navbar-center">
        <form class="form-inline" role="search" action="feed.php" method="GET">
          <input class="form-control mr-sm-2" type="search" placeholder="Search posts..." aria-label="Search"   name="query"  value="<?php echo isset($_GET['query']) ? htmlspecialchars($_GET['query']) : ''; ?>">
          <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form>
      </div>

      <ul class="navbar-nav ml-auto">
        <?php if(isset($_SESSION['Username'])) { ?>
          <li class="nav-item">
            <span class="nav-link text-light">👋 Hello, <?php echo $_SESSION['Username']; ?></span>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout.php">Logout</a>
          </li>
        <?php } else { ?>
          <li class="nav-item">
            <a class="nav-link" href="loginUser.php">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="registerUser.php">Register</a>
          </li>
        <?php } ?>
      </ul>

    </div>
  </div>
</nav>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>
</body>
</html>
