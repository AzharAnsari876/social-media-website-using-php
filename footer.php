<!-- footer.php -->
<footer class="footer bg-dark text-light mt-5">
  <div class="container py-4">

    <!-- Top Row -->
    <div class="row">
      <!-- About -->
      <div class="col-md-4 mb-3">
        <h5 class="text-uppercase mb-3">📝 Blogsy</h5>
        <p class="small text-muted">
          Blogsy is a simple blogging platform for sharing ideas, learning, and creativity.
          Built with ❤️ using PHP & Bootstrap.
        </p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-4 mb-3">
        <h6 class="text-uppercase mb-3">Quick Links</h6>
        <ul class="list-unstyled">
          <li><a href="feed.php" class="text-light text-decoration-none">Home / Feed</a></li>
          <li><a href="createPost.php" class="text-light text-decoration-none">Create Post</a></li>
          <li><a href="myPost.php" class="text-light text-decoration-none">My Posts</a></li>
          <li><a href="loginUser.php" class="text-light text-decoration-none">Login</a></li>
        </ul>
      </div>

      <!-- Contact / Social -->
      <div class="col-md-4 mb-3">
        <h6 class="text-uppercase mb-3">Connect with us</h6>
        <a href="#" class="text-light mr-3"><i class="fab fa-facebook fa-lg"></i></a>
        <a href="#" class="text-light mr-3"><i class="fab fa-twitter fa-lg"></i></a>
        <a href="#" class="text-light mr-3"><i class="fab fa-instagram fa-lg"></i></a>
        <a href="#" class="text-light"><i class="fab fa-linkedin fa-lg"></i></a>
        <p class="small text-muted mt-3">📧 support@blogsy.com</p>
      </div>
    </div>

    <!-- Divider -->
    <hr style="border-color: rgba(255,255,255,0.1);">

    <!-- Bottom Row -->
    <div class="text-center small">
      © <?php echo date("Y"); ?> Blogsy. All rights reserved.
    </div>

  </div>
</footer>

<!-- FontAwesome for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
