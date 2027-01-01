<?php
session_start();
require __DIR__ . '/helpers.php';
require_login();

$errorMessage = '';
$fields = ['alt', 'date', 'category', 'title', 'description', 'readMoreText'];
$input = [];
foreach ($fields as $field) {
    $input[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation
    if (!csrf_valid()) {
        $errorMessage = "Sahifa eskirgan, qaytadan urinib köring!";
    } elseif (empty($_FILES['image']['name'])) {
        $errorMessage = "Rasmni tanlang!";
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
        // Image upload
        $imagePath = store_uploaded_image($_FILES['image'], $uploadError);

        if ($imagePath === null) {
            $errorMessage = $uploadError;
        } else {
            $blogs = load_blogs();

            // New ID: one more than the largest existing ID
            $maxId = 0;
            foreach ($blogs as $b) {
                if (isset($b['id']) && (int)$b['id'] > $maxId) {
                    $maxId = (int)$b['id'];
                }
            }

            $blogs[] = ['id' => $maxId + 1, 'image' => $imagePath] + $input;

            save_blogs($blogs);
            header("Location: index.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yangi blog yaratiş | Blog Creator</title>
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
            <h1>Yangi blog yaratiş</h1>
            <p>Barça maydonlarni töldiring va saqlaş tugmasini bosing</p>
        </div>

        <!-- Form -->
        <form method="POST" action="" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-grid">
                <!-- Image upload -->
                <div class="form-group full-width">
                    <label>
                        <i class="fas fa-image"></i> Rasm yuklaş
                    </label>
                    <div class="file-upload-area" id="fileUploadArea">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span class="upload-text">Rasm tanlaş uçun bosing</span>
                        <span class="upload-hint">JPG, PNG yoki WEBP (max 5MB)</span>
                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept="image/jpeg, image/png, image/webp"
                            onchange="previewFile()">
                    </div>
                    <img id="imagePreview" class="image-preview" alt="Rasm oldindan köriş">
                    <span class="file-name" id="fileName">
                        <i class="fas fa-check-circle"></i>
                        <span id="fileNameText"></span>
                    </span>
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
                        value="<?= htmlspecialchars($input['alt']) ?>">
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
                        value="<?= htmlspecialchars($input['date']) ?>">
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category">
                        <i class="fas fa-folder"></i> Kategoriya
                    </label>
                    <select id="category" name="category">
                        <option value="" disabled selected>Kategoriyani tanlang</option>
                        <?php
                        $categories = ['Sayohat', 'Ovqat', 'Texnologiya', 'Kitob', 'Sport', 'Salomatlik', 'Biznes'];
                        foreach ($categories as $cat):
                            $selected = ($input['category'] === $cat) ? 'selected' : '';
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
                        value="<?= htmlspecialchars($input['title']) ?>">
                </div>

                <!-- Description -->
                <div class="form-group full-width">
                    <label for="description">
                        <i class="fas fa-align-left"></i> Tavsif (description)
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Blog haqida qisqaça tavsif yozing..."><?= htmlspecialchars($input['description']) ?></textarea>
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
                        value="<?= $_SERVER['REQUEST_METHOD'] === 'POST' ? htmlspecialchars($input['readMoreText']) : 'Batafsil' ?>">
                </div>
            </div>

            <!-- Buttons -->
            <div class="form-actions">
                <a href="index.php" class="btn btn-cancel">
                    <i class="fas fa-times"></i> Bekor qiliş
                </a>
                <button type="submit" class="btn btn-save">
                    <i class="fas fa-save"></i> Saqlaş
                </button>
            </div>
        </form>
    </div>

    <!-- Image preview script -->
    <script>
        function previewFile() {
            const fileInput = document.getElementById('image');
            const preview = document.getElementById('imagePreview');
            const fileUploadArea = document.getElementById('fileUploadArea');
            const fileNameEl = document.getElementById('fileName');
            const fileNameText = document.getElementById('fileNameText');
            const file = fileInput.files[0];

            if (file) {
                fileNameText.textContent = file.name;
                fileNameEl.classList.add('show');
                fileUploadArea.classList.add('has-file');

                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.add('show');
                };
                reader.readAsDataURL(file);
            } else {
                preview.classList.remove('show');
                preview.src = '';
                fileNameEl.classList.remove('show');
                fileUploadArea.classList.remove('has-file');
            }
        }
    </script>
</body>

</html>