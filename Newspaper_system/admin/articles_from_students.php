<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit();
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
  exit();
}  
?>
<!doctype html>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body {
      font-family: "Arial";
    }
  </style>
</head>
<body style="background: radial-gradient(1200px 800px at 20% -10%, rgba(36,122,59,0.25), transparent), radial-gradient(1000px 700px at 120% 110%, rgba(36,122,59,0.2), transparent), #0d0f0f;">
  <?php include 'includes/navbar.php'; ?>
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <input type="text" class="form-control mt-4" name="title" placeholder="Input title here">
          </div>
          <div class="form-group">
            <textarea name="description" class="form-control mt-4" placeholder="Submit an article!"></textarea>
          </div>
          <input type="file" name="image" class="form-control" accept="image/*">
          <input type="submit" class="btn btn-primary form-control float-right mt-4 mb-4" name="insertAdminArticleBtn" value="Submit Article">
        </form>

        <div class="display-4">Pending Articles</div>
        <?php $articles = $articleObj->getArticles(); ?>
        <?php foreach ($articles as $article) { ?>
        <div class="card mt-4 shadow articleCard">
          <div class="card-body" style="background: rgba(0,0,0,0.65); color: #e6ffe6;">
            <h1><?php echo $article['title']; ?></h1> 
            <small><?php echo $article['username'] ?> - <?php echo $article['created_at']; ?> </small>
            <?php if ($article['is_active'] == 0) { ?>
              <p class="text-danger">Status: PENDING</p>
            <?php } ?>
            <?php if ($article['is_active'] == 1) { ?>
              <p class="text-success">Status: ACTIVE</p>
            <?php } ?>
            <?php if (!empty($article['image_url'])) { ?>
              <?php 
                $src = $article['image_url'];
                if (strpos($src, 'admin/uploads/') === 0 || strpos($src, 'writer/uploads/') === 0) {
                  $src = 'uploads/' . basename($src);
                }
              ?>
              <img src="<?php echo $src; ?>" class="img-fluid rounded mb-3 w-100" style="max-height: 480px; object-fit: cover;" alt="Article image">
            <?php } ?>
            <p><?php echo $article['content']; ?> </p>
            
            <!-- Delete Form -->
            <form class="deleteArticleForm">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
              <input type="hidden" name="deleteArticleBtn" value="1">
              <button type="submit" class="btn btn-danger float-right mb-4">Delete</button>
            </form>

            <!-- Status Update -->
            <form class="updateArticleStatus">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
              <select name="is_active" class="form-control is_active_select" data-article-id="<?php echo $article['article_id']; ?>">
                <option value="">Select an option</option>
                <option value="0" <?php if($article['is_active']==0) echo "selected"; ?>>Pending</option>
                <option value="1" <?php if($article['is_active']==1) echo "selected"; ?>>Active</option>
              </select>
            </form>

            <!-- Edit Form -->
            <div class="updateArticleForm d-none">
              <h4>Edit the article</h4>
              <form action="core/handleForms.php" method="POST">
                <div class="form-group mt-4">
                  <input type="text" class="form-control" name="title" value="<?php echo $article['title']; ?>">
                </div>
                <div class="form-group">
                  <textarea name="description" class="form-control"><?php echo $article['content']; ?></textarea>
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                  <input type="submit" class="btn btn-primary float-right mt-4" name="editArticleBtn" value="Update Article">
                </div>
              </form>
            </div>
          </div>
        </div>  
        <?php } ?> 
      </div>
    </div>
  </div>
  <script>
    // DELETE article with AJAX
    $(document).on('submit', '.deleteArticleForm', function (event) {
      event.preventDefault();
      var formData = $(this).serialize();

      if (confirm("Are you sure you want to delete this article?")) {
        $.ajax({
          type:"POST",
          url: "core/handleForms.php",
          data:formData,
          success: function (data) {
            if (data.trim() === "1" || data.trim().toLowerCase() === "success") {
              alert("Article deleted successfully!");
              location.reload();
            } else {
              alert("Deletion failed: " + data);
            }
          },
          error: function(xhr, status, error) {
            alert("AJAX error: " + error);
          }
        });
      }
    });

    // UPDATE status with AJAX
    $('.is_active_select').on('change', function (event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).data('article-id'),
        status: $(this).val(),
        updateArticleVisibility:1
      };

      if (formData.article_id != "" && formData.status != "") {
        $.ajax({
          type:"POST",
          url: "core/handleForms.php",
          data:formData,
          success: function (data) {
            if (data.trim() === "1" || data.trim().toLowerCase() === "success") {
              location.reload();
            } else {
              alert("Visibility update failed: " + data);
            }
          },
          error: function(xhr, status, error) {
            alert("AJAX error: " + error);
          }
        });
      }
    });
  </script>
</body>
</html>
