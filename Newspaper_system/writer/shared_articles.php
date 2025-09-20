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
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body { font-family: "Arial"; }
    </style>
  </head>
  <body style="background: radial-gradient(1100px 700px at -10% 10%, rgba(47,143,70,0.18), transparent), radial-gradient(1000px 700px at 120% 110%, rgba(47,143,70,0.15), transparent), #f6fff7;">
    <?php include 'include/navbar.php'; ?>
    <div class="container-fluid">
      <div class="display-4 text-center">Shared With Me</div>
      <div class="row justify-content-center">
        <div class="col-md-8">
          <?php $shared = $sharedAccessObj->getSharedWithUser($_SESSION['user_id']); ?>
          <?php if (!$shared) { ?>
            <div class="alert alert-info mt-4">No shared articles yet.</div>
          <?php } ?>
          <?php foreach ($shared as $s) { ?>
          <div class="card mt-4 shadow">
            <div class="card-body" style="background: rgba(255,255,255,0.9);">
              <h3 class="mb-1"><?php echo $s['title']; ?></h3>
              <small>Owner: <?php echo $s['owner_name']; ?> | Shared on: <?php echo $s['created_at']; ?></small>
              <?php 
                $article = $articleObj->getArticles($s['article_id']);
              ?>
              <?php if (!empty($article['image_url'])) { ?>
                <?php $img = strpos($article['image_url'], 'uploads/') === 0 ? ('writer/' . $article['image_url']) : $article['image_url']; ?>
                <img src="<?php echo $img; ?>" class="img-fluid rounded my-3 w-100" style="max-height: 480px; object-fit: cover;" alt="Article image">
              <?php } ?>
              <p>
                <?php if (!empty($article['category_id'])) { 
                  $c = $categoryObj->getCategoryById($article['category_id']);
                  if ($c) { echo '<span class="badge badge-info mr-2">' . htmlspecialchars($c['name']) . '</span>'; }
                } ?>
                <?php echo $article['content']; ?>
              </p>
              <div class="updateArticleForm">
                <h5>Edit the article</h5>
                <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                  <div class="form-group mt-2">
                    <input type="text" class="form-control" name="title" value="<?php echo $article['title']; ?>">
                  </div>
                  <div class="form-group">
                    <textarea name="description" class="form-control"><?php echo $article['content']; ?></textarea>
                    <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                    <select name="category_id" class="form-control mt-2">
                      <option value="">Select category</option>
                      <?php foreach ($categoryObj->getCategories() as $cat) { ?>
                        <option value="<?php echo $cat['category_id']; ?>" <?php echo ($article['category_id'] == $cat['category_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                      <?php } ?>
                    </select>
                    <input type="file" name="image" class="form-control mt-2" accept="image/*">
                    <input type="submit" class="btn btn-success float-right mt-3" name="editArticleBtn" value="Save Changes">
                  </div>
                </form>
              </div>
            </div>
          </div>
          <?php } ?> 
        </div>
      </div>
    </div>
  </body>
</html>


