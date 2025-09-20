<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}
if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  </head>
  <body style="background: #f6fff7 url('https://images.unsplash.com/photo-1520975618313-6df23647b6ea?q=80&w=1600&auto=format&fit=crop') center/cover no-repeat fixed;">
    <?php include 'include/navbar.php'; ?>
    <div class="container-fluid">
      <div class="display-4 text-center">Notifications</div>
      <div class="row justify-content-center">
        <div class="col-md-8">
          <?php $notes = $notificationObj->getNotifications($_SESSION['user_id']); ?>
          <?php if (!$notes) { ?>
            <div class="alert alert-info mt-4">You're all caught up!</div>
          <?php } ?>
          <?php foreach ($notes as $n) { ?>
            <div class="card mt-3">
              <div class="card-body" style="background: rgba(255,255,255,0.9);">
                <p class="mb-1"><?php echo $n['message']; ?></p>
                <small><?php echo $n['created_at']; ?></small>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </body>
</html>


