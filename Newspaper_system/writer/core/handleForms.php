<?php  
session_start();
require_once '../classloader.php';

// ---------------- REGISTER ----------------
if (isset($_POST['insertNewUserBtn'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password === $confirm_password) {
            if (!$userObj->usernameExists($username)) {
                if ($userObj->registerUser($username, $email, $password)) {
                    header("Location: ../login.php");
                    exit;
                } else {
                    $_SESSION['message'] = "An error occurred with the query!";
                }
            } else {
                $_SESSION['message'] = "$username is already taken";
            }
        } else {
            $_SESSION['message'] = "Passwords do not match";
        }
    } else {
        $_SESSION['message'] = "Please fill all fields";
    }
    $_SESSION['status'] = '400';
    header("Location: ../register.php");
    exit;
}

// ---------------- LOGIN ----------------
if (isset($_POST['loginUserBtn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        if ($userObj->loginUser($email, $password)) {
            header("Location: ../index.php");
            exit;
        } else {
            $_SESSION['message'] = "Invalid username or password";
        }
    } else {
        $_SESSION['message'] = "Please fill all fields";
    }
    $_SESSION['status'] = "400";
    header("Location: ../login.php");
    exit;
}

// ---------------- LOGOUT ----------------
if (isset($_GET['logoutUserBtn'])) {
    $userObj->logout();
    header("Location: ../index.php");
    exit;
}

// ---------------- INSERT ARTICLE ----------------
if (isset($_POST['insertArticleBtn'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $author_id = $_SESSION['user_id'];
    $category_id = isset($_POST['category_id']) && $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;
    $image_url = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $safeName = 'img_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
        $uploadDir = dirname(__DIR__) . '/uploads/';
        if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0777, true); }
        $dest = $uploadDir . $safeName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
            $image_url = 'uploads/' . $safeName;
        }
    }

    if ($articleObj->createArticle($title, $description, $author_id, $image_url, $category_id)) {
        header("Location: ../index.php");
        exit;
    }
}

// ---------------- EDIT ARTICLE ----------------
if (isset($_POST['editArticleBtn'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $article_id = $_POST['article_id'];
    $category_id = isset($_POST['category_id']) && $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;
    $image_url = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $safeName = 'img_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
        $uploadDir = dirname(__DIR__) . '/uploads/';
        if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0777, true); }
        $dest = $uploadDir . $safeName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
            $image_url = 'uploads/' . $safeName;
        }
    }

    if ($articleObj->updateArticle($article_id, $title, $description, $image_url, $category_id)) {
        header("Location: ../articles_submitted.php");
        exit;
    }
}

// ---------------- DELETE ARTICLE ----------------
if (isset($_POST['deleteArticleBtn'])) {
    $article_id = $_POST['article_id'];
    echo $articleObj->deleteArticle($article_id) ? 1 : 0;
    exit;
}

// ---------------- REQUEST EDIT ACCESS ----------------
if (isset($_POST['requestEditBtn'])) {
	$article_id = $_POST['article_id'];
	$requester_id = $_SESSION['user_id'];
	
	if ($articleObj->createEditRequest($article_id, $requester_id)) {
		$_SESSION['message'] = "Edit request sent successfully!";
		$_SESSION['status'] = '200';
	} else {
		$_SESSION['message'] = "Edit request already exists or failed to send.";
		$_SESSION['status'] = '400';
	}
	header("Location: ../index.php");
}


// ---------------- UPDATE REQUEST STATUS ----------------
if (isset($_POST['updateEditRequestStatus'])) {
    $request_id = (int)$_POST['request_id'];
    $status = $_POST['status']; // accepted or rejected
    $ok = 0;

    $reqs = $editRequestObj->executeQuery("SELECT * FROM edit_requests WHERE request_id = ?", [$request_id]);
    if ($reqs && count($reqs) > 0) {
        $req = $reqs[0];
        if ((int)$req['owner_id'] === (int)$_SESSION['user_id']) {
            $ok = $editRequestObj->updateStatus($request_id, $status);
            if ($ok && $status === 'accepted') {
                $sharedAccessObj->grantAccess($req['article_id'], $req['owner_id'], $req['requester_id']);
            }
            $notificationObj->createNotification(
                $req['requester_id'], 
                'Your edit request for article #' . $req['article_id'] . ' was ' . $status . '.'
            );
        }
    }
    echo $ok ? 1 : 0;
    exit;
}
