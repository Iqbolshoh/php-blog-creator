<?php
session_start();
require __DIR__ . '/helpers.php';
require_login();

$blogs = load_blogs();
?>

<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog boşqaruvi | Blog Creator</title>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/admin.css">
</head>

<body>
    <div class="admin-container">
        <!-- Header -->
        <div class="admin-header">
            <h1>
                <i class="fas fa-newspaper"></i>
                Blog boşqaruvi
            </h1>
            <div class="header-actions">
                <a href="../" class="btn btn-back">
                    <i class="fas fa-arrow-left"></i> Orqaga
                </a>
                <a href="create.php" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> Yangi blog yaratiş
                </a>
                <a href="logout.php" class="btn btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Çiqiş
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="table-wrapper">
            <div class="table-scroll">
                <?php if (!empty($blogs)) : ?>
                    <table>
                        <thead>
                            <tr>
                                <th>№</th>
                                <th>Rasm</th>
                                <th>Sana</th>
                                <th>Kategoriya</th>
                                <th>Sarlavha</th>
                                <th>Tavsif</th>
                                <th>Tugma matni</th>
                                <th>Harakatlar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($blogs as $i => $blog) : ?>
                                <tr>
                                    <td><strong><?= $i + 1 ?></strong></td>
                                    <td class="td-image">
                                        <?php
                                        $imageUrl = preg_match('#^https?://#', (string) $blog['image']) ? $blog['image'] : '../' . $blog['image'];
                                        ?>

                                        <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($blog['alt']) ?>">
                                    </td>
                                    <td class="td-date">
                                        <i class="far fa-calendar-alt" style="color:#b47c5a; margin-right:4px;"></i>
                                        <?= htmlspecialchars($blog['date']) ?>
                                    </td>
                                    <td>
                                        <span class="category-badge"><?= htmlspecialchars($blog['category']) ?></span>
                                    </td>
                                    <td><div class="td-title"><?= htmlspecialchars($blog['title']) ?></div></td>
                                    <td><div class="td-desc"><?= htmlspecialchars($blog['description']) ?></div></td>
                                    <td><?= htmlspecialchars($blog['readMoreText']) ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <!-- Edit button -->
                                            <a href="edit.php?id=<?= urlencode((string) $blog['id']) ?>" class="btn btn-edit">
                                                <i class="fas fa-pen-to-square"></i> Tahrirlaş
                                            </a>
                                            <!-- Delete form -->
                                            <form action="delete.php" method="POST" class="delete-form" onsubmit="return confirm('Rostdan ham uşbu blogni öçirmoqçimisiz?');">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $blog['id']) ?>">
                                                <button type="submit" class="btn btn-delete">
                                                    <i class="fas fa-trash-can"></i> Öçiriş
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <div class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>Hozirça heç qanday blog mavjud emas.</p>
                        <a href="create.php" class="btn btn-primary" style="margin-top:1rem;">
                            <i class="fas fa-plus-circle"></i> Birinçi blogni yaratiş
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>