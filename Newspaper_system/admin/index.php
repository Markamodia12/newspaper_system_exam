<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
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
  </head >
  <body style="background: radial-gradient(1200px 800px at 20% -10%, rgba(36,122,59,0.25), transparent), radial-gradient(1000px 700px at 120% 110%, rgba(36,122,59,0.2), transparent), #0d0f0f;">
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
    <div class="display-4 text-center" style="color: white;">
  Hello there and welcome to the admin side! 
  <span class="text-success"><?php echo $_SESSION['username']; ?></span>. 
  Here are all the articles
</div>
      <div class="row justify-content-center">
        <div class="col-md-6">
          <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
              <input type="text" class="form-control mt-4" name="title" placeholder="Input title here">
            </div>
            <div class="form-group">
              <textarea name="description" class="form-control mt-4" placeholder="Message as admin"></textarea>
            </div>
            <div class="form-group">
              <select name="category_id" class="form-control mt-2">
                <option value="">Select category (optional)</option>
                <?php foreach ($categoryObj->getCategories() as $cat) { ?>
                  <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php } ?>
              </select>
            </div>
            <input type="file" name="image" class="form-control" accept="image/*">
            <input type="submit" class="btn btn-primary form-control float-right mt-4 mb-4" name="insertAdminArticleBtn">
          </form>
          <div class="card p-3 mb-3">
            <form action="core/handleForms.php" method="POST">
              <div class="input-group">
                <input type="text" class="form-control" name="name" placeholder="Create new category (e.g., News, Editorial)">
                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="submit" name="createCategoryBtn">Add Category</button>
                </div>
              </div>
            </form>
          </div>
          <?php $articles = $articleObj->getActiveArticles(); ?>
          <?php foreach ($articles as $article) { ?>
          <div class="card mt-4 shadow">
            <div class="card-body" style="background: rgba(0,0,0,0.65); color: #e6ffe6;">
              <h1><?php echo $article['title']; ?></h1> 
              <?php if ($article['is_admin'] == 1) { ?>
                <p><small class="bg-primary text-white p-1">  
                  Message From Admin
                </small></p>
              <?php } ?>
              <small><strong><?php echo $article['username'] ?></strong> - <?php echo $article['created_at']; ?> 
              <?php if (!empty($article['category_id'])) { 
                 $c = $categoryObj->getCategoryById($article['category_id']);
                 if ($c) { echo ' | <span class="badge badge-info">' . htmlspecialchars($c['name']) . '</span>'; }
              } ?></small>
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
            </div>
          </div>  
          <?php } ?> 
        </div>
      </div>
    </div>
  </body>
</html>