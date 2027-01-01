<?php
session_start();
require __DIR__ . '/helpers.php';
require_login();

// Check the id parameter
$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
if ($id === '') {
    header("Location: index.php");
    exit;
}

$blogs = load_blogs();

// Find the post by id
$blog = null;
$blogIndex = null;
foreach ($blogs as $i => $b) {
    if (isset($b['id']) && (string)$b['id'] === $id) {
        $blog = $b;
        $blogIndex = $i;
        break;
    }
}

// Post not found
if ($blog === null) {
    header("Location: index.php");
    exit;
}

$message = '';
$errorMessage = '';

// Form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = [];
    foreach (['alt', 'date', 'category', 'title', 'description', 'readMoreText'] as $field) {
        $input[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
    }

    // Validation
    if (!csrf_valid()) {
        $errorMessage = "Sahifa eskirgan, qaytadan urinib köring!";
    } elseif ($input['alt'] === '') {
        $errorMessage = "Rasm uçun alt matni kiriting!";
    } elseif ($input['date'] === '') {
        $errorMessage = "Sana kiriting!";
    } elseif ($input['category'] === '') {
        $errorMessage = "Kategoriyani tanlang!";
    } elseif ($input['title'] === '') {
        $errorMessage = "Sarlavha kiriting!";
    } elseif ($input['description'] === '') {
        $errorMessage = "Tavsif kiriting!";
    } elseif ($input['readMoreText'] === '') {
        $errorMessage = "Batafsil tugmasi matnini kiriting!";
    } else {
        // Keep the current image unless a new one is uploaded
        $imagePath = $blog['image'];

        if (($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $newImage = store_uploaded_image($_FILES['image'], $uploadError);

            if ($newImage === null) {
                $errorMessage = $uploadError;
            } else {
                // Delete the old image only after the new one is stored
                delete_uploaded_image($blog['image']);
                $imagePath = $newImage;
            }
        }

        if ($errorMessage === '') {
            // Update the post
            $blogs[$blogIndex] = ['id' => $blog['id'], 'image' => $imagePath] + $input;
            save_blogs($blogs);

            // Reload the updated post
            $blog = $blogs[$blogIndex];
            $message = "Blog muvaffaqiyatli yangilandi!";
        }
    }
}

// Resolve the image URL
$imageSrc = (string) $blog['image'];
$displaySrc = preg_match('#^https?://#', $imageSrc) ? $imageSrc : '../' . $imageSrc;
?>

<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogni tahrirlaş | Blog Creator</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/create-edit.css">
</head>

<body>

    <!-- Error message -->
    <?php if (!empty($errorMessage)): ?>
        <div class="error-toast" id="errorToast">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($errorMessage) ?>
            <button class="close-toast" onclick="document.getElementById('errorToast').remove()">&times;</button>
        </div>
    <?php endif; ?>

    <div class="form-container">
        <!-- Back link -->
        <a href="index.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Blog röyxatiga qaytiş
        </a>

        <!-- Heading -->
        <div class="form-header">
            <div class="icon-circle">
                <i class="fas fa-pen-to-square"></i>
            </div>
            <h1>Blogni tahrirlaş</h1>
            <p>ID: <?= htmlspecialchars($id) ?> - "<?= htmlspecialchars($blog['title']) ?>"</p>
        </div>

        <!-- Success message -->
        <?php if ($message): ?>
            <div class="success-toast" id="successToast">
                <i class="fas fa-check-circle"></i>
                <?= htmlspecialchars($message) ?>
                <button class="close-toast" onclick="document.getElementById('successToast').remove()">&times;</button>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" action="" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-grid">
                <!-- Current image -->
                <div class="form-group full-width">
                    <label>
                        <i class="fas fa-image"></i> Joriy rasm
                    </label>
                    <img
                        src="<?= htmlspecialchars($displaySrc) ?>"
                        alt="<?= htmlspecialchars($blog['alt']) ?>"
                        class="current-image"
                        id="currentImage">
                </div>

                <!-- New image upload -->
                <div class="form-group full-width">
                    <label>
                        <i class="fas fa-cloud-upload-alt"></i> Yangi rasm yuklaş
                    </label>
                    <div class="file-upload-wrapper">
                        <div class="file-upload-area" id="fileUploadArea">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span class="upload-text">Yangi rasm tanlaş uçun bosing</span>
                            <span class="upload-hint">JPG, PNG yoki WEBP (max 5MB)</span>
                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept="image/jpeg, image/png, image/webp"
                                onchange="previewFile()">
                        </div>
                        <span class="file-name-indicator" id="fileNameIndicator">
                            <i class="fas fa-check-circle"></i>
                            <span id="fileNameText"></span>
                        </span>
                        <p class="keep-current">
                            <i class="fas fa-info-circle"></i> Agar yangi rasm tanlamasangiz, joriy rasm saqlanib qoladi.
                        </p>
                    </div>
                </div>

                <!-- Alt text -->
                <div class="form-group full-width">
                    <label for="alt">
                        <i class="fas fa-tag"></i> Rasm uçun alt matni
                    </label>
                    <input
                        type="text"
                        id="alt"
                        name="alt"
                        placeholder="Toğ manzarasi"
                        value="<?= htmlspecialchars($blog['alt']) ?>">
                </div>

                <!-- Date -->
                <div class="form-group">
                    <label for="date">
                        <i class="far fa-calendar-alt"></i> Sana
                    </label>
                    <input
                        type="text"
                        id="date"
                        name="date"
                        placeholder="19-iyun, 2026"
                        value="<?= htmlspecialchars($blog['date']) ?>">
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category">
                        <i class="fas fa-folder"></i> Kategoriya
                    </label>
                    <select id="category" name="category">
                        <option value="" disabled>Kategoriyani tanlang</option>
                        <?php
                        $categories = ['Sayohat', 'Ovqat', 'Texnologiya', 'Kitob', 'Sport', 'Salomatlik', 'Biznes'];
                        foreach ($categories as $cat):
                            $selected = ($blog['category'] === $cat) ? 'selected' : '';
                        ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= $selected ?>><?= htmlspecialchars($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Heading -->
                <div class="form-group full-width">
                    <label for="title">
                        <i class="fas fa-heading"></i> Sarlavha
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        placeholder="Blog sarlavhasini kiriting"
                        value="<?= htmlspecialchars($blog['title']) ?>">
                </div>

                <!-- Description -->
                <div class="form-group full-width">
                    <label for="description">
                        <i class="fas fa-align-left"></i> Tavsif (description)
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Blog haqida qisqaça tavsif yozing..."><?= htmlspecialchars($blog['description']) ?></textarea>
                </div>

                <!-- Button text -->
                <div class="form-group">
                    <label for="readMoreText">
                        <i class="fas fa-arrow-right"></i> "Batafsil" tugmasi matni
                    </label>
                    <input
                        type="text"
                        id="readMoreText"
                        name="readMoreText"
                        placeholder="Batafsil"
                        value="<?= htmlspecialchars($blog['readMoreText']) ?>">
                </div>
            </div>

            <!-- Buttons -->
            <div class="form-actions">
                <a href="index.php" class="btn btn-cancel">
                    <i class="fas fa-times"></i> Bekor qiliş
                </a>
                <button type="submit" class="btn btn-save">
                    <i class="fas fa-save"></i> Yangilaş
                </button>
            </div>
        </form>
    </div>

    <!-- JavaScript -->
    <script>
        const originalSrc = <?= json_encode($displaySrc, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        function previewFile() {
            const fileInput = document.getElementById('image');
            const currentImage = document.getElementById('currentImage');
            const fileUploadArea = document.getElementById('fileUploadArea');
            const fileNameIndicator = document.getElementById('fileNameIndicator');
            const fileNameText = document.getElementById('fileNameText');
            const file = fileInput.files[0];

            if (file) {
                fileNameText.textContent = file.name;
                fileNameIndicator.classList.add('show');
                fileUploadArea.classList.add('has-file');

                const reader = new FileReader();
                reader.onload = function(e) {
                    currentImage.src = e.target.result;
                };
                reader.readAsDataURL(file);
            } else {
                fileNameIndicator.classList.remove('show');
                fileUploadArea.classList.remove('has-file');
                currentImage.src = originalSrc;
            }
        }
    </script>
</body>

</html>