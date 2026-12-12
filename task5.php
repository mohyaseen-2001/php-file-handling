<?php
$message = '';
$savedImage = '';
$uploadDirectory = __DIR__ . '/uploads/';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $message = 'Choose an image to upload.';
    } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
        $message = 'Image must be 2 MB or smaller.';
    } else {
        $tmpFile = $_FILES['image']['tmp_name'];
        $imageInfo = @getimagesize($tmpFile);
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpFile);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        if ($imageInfo === false || !isset($allowed[$mime])) {
            $message = 'Only valid JPG and PNG images are allowed.';
        } else {
            $savedImage = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
            if (!move_uploaded_file($tmpFile, $uploadDirectory . $savedImage)) {
                $message = 'Could not save the upload.';
                $savedImage = '';
            } else {
                $message = 'Image uploaded successfully.';
            }
        }
    }
}
?>
<!doctype html><html lang="en"><meta charset="utf-8"><title>Task 5</title><link rel="stylesheet" href="style.css"><body><main class="container"><section class="panel"><h1>Task 5: Image upload</h1><?php if ($message !== ''): ?><p class="<?= $savedImage !== '' ? 'message' : 'error' ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?><form method="post" enctype="multipart/form-data"><label for="image">Choose JPG or PNG (max 2 MB)</label><input id="image" type="file" name="image" accept="image/jpeg,image/png" required><button type="submit">Upload image</button></form><?php if ($savedImage !== ''): ?><p>Saved as <code><?= htmlspecialchars($savedImage, ENT_QUOTES, 'UTF-8') ?></code></p><img src="uploads/<?= rawurlencode($savedImage) ?>" alt="Uploaded image" style="max-width:260px;border-radius:10px"><?php endif; ?><a class="button" href="index.php">All tasks</a></section></main></body></html>
