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
  <style>
    body {
      font-family: "Arial";
    }
  </style>
</head>
<body style="background: radial-gradient(1100px 700px at -10% 10%, rgba(47,143,70,0.18), transparent), radial-gradient(1000px 700px at 120% 110%, rgba(47,143,70,0.15), transparent), #f6fff7;">
  <?php include 'include/navbar.php'; ?>
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <!-- Create article form -->
        <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <input type="text" class="form-control mt-4" name="title" placeholder="Input title here" required>
          </div>
          <div class="form-group">
            <textarea name="description" class="form-control mt-4" placeholder="Submit an article!" required></textarea>
          </div>
          <div class="form-group">
            <select name="category_id" class="form-control mt-2" required>
              <option value="">Select category</option>
              <?php foreach ($categoryObj->getCategories() as $cat) { ?>
                <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
              <?php } ?>
            </select>
          </div>
          <input type="file" name="image" class="form-control" accept="image/*">
          <input type="submit" class="btn btn-primary form-control float-right mt-4 mb-4" name="insertArticleBtn" value="Submit">
        </form>

        <div class="display-4">Double click to edit article</div>

        <?php $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); ?>
        <?php foreach ($articles as $article) { ?>
          <div class="card mt-4 shadow articleCard">
            <div class="card-body" style="background: rgba(255,255,255,0.9);">
              <h1><?php echo htmlspecialchars($article['title']); ?></h1> 
              <small><?php echo htmlspecialchars($article['username']); ?> - <?php echo $article['created_at']; ?> </small>
              <?php if (!empty($article['category_id'])) { 
                $c = $categoryObj->getCategoryById($article['category_id']);
                if ($c) { echo '<div><span class="badge badge-info">' . htmlspecialchars($c['name']) . '</span></div>'; }
              } ?>
              
              <?php if ($article['is_active'] == 0) { ?>
                <p class="text-danger">Status: PENDING</p>
              <?php } elseif ($article['is_active'] == 1) { ?>
                <p class="text-success">Status: ACTIVE</p>
              <?php } ?>

              <?php if (!empty($article['image_url'])) { 
                $img = $article['image_url'];
                if (strpos($img, 'uploads/') === 0) {
                  $img = $img; 
                }
              ?>
                <img src="<?php echo $img; ?>" class="img-fluid rounded mb-3 w-100" style="max-height: 480px; object-fit: cover;" alt="Article image">
              <?php } ?>

              <p><?php echo nl2br(htmlspecialchars($article['content'])); ?> </p>

              <!-- Delete form -->
              <form class="deleteArticleForm">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <input type="submit" class="btn btn-danger float-right mb-4 deleteArticleBtn" value="Delete">
              </form>

              <!-- Request edit form -->
              <form class="requestEditForm mt-1">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <button type="button" class="btn btn-outline-success btn-sm requestEditBtn">Request Edit Access</button>
              </form>

              <!-- Update article form (hidden until double-click) -->
              <div class="updateArticleForm d-none">
                <h4>Edit the article</h4>
                <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                  <div class="form-group mt-4">
                    <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                  </div>
                  <div class="form-group">
                    <textarea name="description" class="form-control"><?php echo htmlspecialchars($article['content']); ?></textarea>
                    <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                    <select name="category_id" class="form-control mt-2">
                      <option value="">Select category</option>
                      <?php foreach ($categoryObj->getCategories() as $cat) { ?>
                        <option value="<?php echo $cat['category_id']; ?>" <?php echo ($article['category_id'] == $cat['category_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                      <?php } ?>
                    </select>
                    <input type="file" name="image" class="form-control mt-2" accept="image/*">
                    <input type="submit" class="btn btn-primary float-right mt-4" name="editArticleBtn" value="Update">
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
    // Toggle edit form
    $('.articleCard').on('dblclick', function () {
      $(this).find('.updateArticleForm').toggleClass('d-none');
    });

    // Delete article via AJAX
    $('.deleteArticleForm').on('submit', function (event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).find('.article_id').val(),
        deleteArticleBtn: 1
      };
      if (confirm("Are you sure you want to delete this article?")) {
        $.ajax({
          type:"POST",
          url: "core/handleForms.php",
          data:formData,
          success: function (data) {
            if (data.trim() === "1") {
              location.reload();
            } else {
              alert("Deletion failed: " + data);
            }
          },
          error: function(xhr, status, error) {
            alert("Server error: " + xhr.responseText);
          }
        });
      }
    });

    // Request edit access via AJAX
    $('.requestEditBtn').on('click', function () {
      var articleId = $(this).closest('.requestEditForm').find('.article_id').val();

      $.ajax({
        type: "POST",
        url: "core/handleForms.php",
        data: { requestEditAccess: true, article_id: articleId },
        success: function (response) {
          if (response.trim() === "1") {
            alert("Request sent successfully!");
          } else {
            alert("Server Response: " + response);
          }
        },
        error: function(xhr, status, error) {
          console.error("AJAX Error:", status, error, xhr.responseText);
          alert("Server Error: " + xhr.responseText);
        }
      });
    });
  </script>
</body>
</html>
