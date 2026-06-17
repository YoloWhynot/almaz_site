<?php

session_start();

require_once __DIR__ . '/../includes/db.php';

$page_title = 'Админ-панель - ООО «Алмаз»';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php?redirect=admin/index.php');
    exit;
}

if (!function_exists('getData')) {
function getData($file) {
    $path = __DIR__ . '/../data/' . $file;
    if (file_exists($path)) {
        $json = file_get_contents($path);
        return json_decode($json, true);
    }
    return [];
}
}

if (!function_exists('saveData')) {
function saveData($file, $data) {
    $path = __DIR__ . '/../data/' . $file;
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
}

$materials = getData('materials.json');
$orders = getData('orders.json');
$users = getData('users.json');
$contactRequests = getContactRequests();

usort($orders, function($a, $b) {
    return (int)$b['id'] <=> (int)$a['id'];
});

$activeTab = $_GET['tab'] ?? 'orders';

$editMaterial = null;
if ($activeTab === 'materials' && isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    foreach ($materials as $m) {
        if ($m['id'] === $editId) {
            $editMaterial = $m;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    
    <header class="header admin-header">
        <div class="container header-container">
            <a href="index.php" class="logo">
                <img src="../img/logo1.png" alt="ООО Алмаз" style="height: 50px; width: auto;">
            </a>
            <span class="admin-badge">Админ-панель</span>
            <div class="header-actions">
                <a href="../account.php" class="btn btn-secondary btn-sm">Личный кабинет</a>
                <a href="../handler.php?action=logout" class="btn btn-primary btn-sm">Выход</a>
            </div>
        </div>
    </header>

    <section class="admin-page">
        <div class="container">
            <div class="admin-container">
                <div class="admin-sidebar">
                    <h3>Меню</h3>
                    <nav class="admin-nav">
                        <a href="?tab=orders" class="<?php echo $activeTab === 'orders' ? 'active' : ''; ?>">📦 Заказы</a>
                        <a href="?tab=materials" class="<?php echo $activeTab === 'materials' ? 'active' : ''; ?>">🪨 Товары</a>
                        <a href="?tab=requests" class="<?php echo $activeTab === 'requests' ? 'active' : ''; ?>">✉ Заявки</a>
                        <a href="?tab=users" class="<?php echo $activeTab === 'users' ? 'active' : ''; ?>">👥 Пользователи</a>
                    </nav>
                </div>

                <div class="admin-content">
                    <?php if ($activeTab === 'orders'): ?>
                    <h2>Управление заказами</h2>
                    <div class="admin-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Пользователь</th>
                                    <th>Товары</th>
                                    <th>Сумма</th>
                                    <th>Дата</th>
                                    <th>Статус</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                <?php 
                                $user = null;
                                foreach ($users as $u) {
                                    if ($u['id'] === $order['user_id']) {
                                        $user = $u;
                                        break;
                                    }
                                }
                                ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo $user ? htmlspecialchars($user['name']) : 'ID: ' . $order['user_id']; ?></td>
                                    <td>
                                        <?php foreach ($order['items'] as $item): ?>
                                        <div><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?></div>
                                        <?php endforeach; ?>
                                    </td>
                                    <td><?php echo number_format($order['total'] + $order['delivery_cost'], 0, '', ' '); ?>₽</td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($order['created'])); ?></td>
                                    <td>
                                        <select class="status-select" data-order-id="<?php echo $order['id']; ?>">
                                            <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Ожидает</option>
                                            <option value="in_progress" <?php echo $order['status'] === 'in_progress' ? 'selected' : ''; ?>>В работе</option>
                                            <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Выполнен</option>
                                            <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Отменен</option>
                                        </select>
                                    </td>
                                    <td>
                                        <button class="admin-btn delete" onclick="deleteOrder(<?php echo $order['id']; ?>)">Удалить</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php elseif ($activeTab === 'materials'): ?>
                    <h2>Управление товарами</h2>

                    <div class="admin-actions-bar">
                        <?php if (!$editMaterial): ?>
                        <button class="btn btn-primary" onclick="showAddMaterialForm()">+ Добавить товар</button>
                        <?php else: ?>
                        <a href="?tab=materials" class="btn btn-secondary">← Назад к списку</a>
                        <?php endif; ?>
                    </div>

                    <div id="materialFormContainer" class="add-material-form" style="<?php echo ($editMaterial || isset($_GET['show_form'])) ? 'display: block;' : 'display: none;'; ?>">
                        <h3><?php echo $editMaterial ? 'Редактировать товар' : 'Добавить новый товар'; ?></h3>
                        <form id="materialForm" class="material-form" enctype="multipart/form-data">
                            <input type="hidden" id="materialId" name="material_id" value="<?php echo $editMaterial ? $editMaterial['id'] : ''; ?>">
                            <input type="hidden" id="formAction" name="action" value="<?php echo $editMaterial ? 'update_material' : 'add_material'; ?>">
                            
                            <div class="form-group">
                                <label class="form-label">Название</label>
                                <input type="text" name="name" class="form-input" required value="<?php echo $editMaterial ? htmlspecialchars($editMaterial['name']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Категория</label>
                                <select name="category" class="form-select" required>
                                    <option value="Песок" <?php echo ($editMaterial && $editMaterial['category'] === 'Песок') ? 'selected' : ''; ?>>Песок</option>
                                    <option value="Щебень" <?php echo ($editMaterial && $editMaterial['category'] === 'Щебень') ? 'selected' : ''; ?>>Щебень</option>
                                    <option value="ПГС" <?php echo ($editMaterial && $editMaterial['category'] === 'ПГС') ? 'selected' : ''; ?>>ПГС</option>
                                    <option value="ЦПС" <?php echo ($editMaterial && $editMaterial['category'] === 'ЦПС') ? 'selected' : ''; ?>>ЦПС</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Цена (₽)</label>
                                <input type="number" name="price" class="form-input" required value="<?php echo $editMaterial ? $editMaterial['price'] : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Единица измерения</label>
                                <input type="text" name="unit" class="form-input" value="<?php echo $editMaterial ? htmlspecialchars($editMaterial['unit']) : 'тонна'; ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Описание</label>
                                <textarea name="description" class="form-input form-textarea"><?php echo $editMaterial ? htmlspecialchars($editMaterial['description']) : ''; ?></textarea>
                            </div>
                            
                            <?php if ($editMaterial && !empty($editMaterial['image']) && $editMaterial['image'] !== 'default.jpg'): ?>
                            <div class="form-group">
                                <label class="form-label">Текущее фото</label>
                                <div style="margin-bottom: 10px;">
                                    <img src="../img/<?php echo htmlspecialchars($editMaterial['image']); ?>" alt="" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                                </div>
                                <label class="form-label">Заменить фото (оставьте пустым, чтобы сохранить текущее)</label>
                            </div>
                            <?php endif; ?>
                            
                            <div class="form-group">
                                <label class="form-label"><?php echo $editMaterial ? 'Новое фото (необязательно)' : 'Фотография товара'; ?></label>
                                <input type="file" name="image" id="imageInput" class="form-input" accept="image/*" onchange="previewImage(this)">
                                <img id="preview" class="preview-image" alt="Предпросмотр" style="<?php echo ($editMaterial && !empty($editMaterial['image']) && $editMaterial['image'] !== 'default.jpg') ? 'display: none;' : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Фото по ссылке</label>
                                <input type="url" name="image_url" class="form-input" placeholder="https://example.com/material.jpg" value="<?php echo ($editMaterial && isExternalImage($editMaterial['image'] ?? '')) ? htmlspecialchars($editMaterial['image']) : ''; ?>">
                                <small class="form-hint">Можно вставить ссылку на изображение. Если выбран локальный файл, он будет использован вместо ссылки.</small>
                            </div>
                            
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary"><?php echo $editMaterial ? 'Сохранить изменения' : 'Добавить'; ?></button>
                                <?php if ($editMaterial): ?>
                                <a href="?tab=materials" class="btn btn-secondary" style="margin-left: 10px;">Отмена</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>

                    <div class="admin-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Фото</th>
                                    <th>Название</th>
                                    <th>Категория</th>
                                    <th>Цена</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($materials as $material): ?>
                                <tr>
                                    <td><?php echo $material['id']; ?></td>
                                    <td>
                                        <?php if (!empty($material['image']) && $material['image'] !== 'default.jpg' && (isExternalImage($material['image']) || file_exists(__DIR__ . '/../img/' . $material['image']))): ?>
                                        <img src="<?php echo isExternalImage($material['image']) ? htmlspecialchars($material['image']) : '../img/' . htmlspecialchars($material['image']); ?>" alt="<?php echo htmlspecialchars($material['name']); ?>" class="material-image-thumb">
                                        <?php else: ?>
                                        <div class="material-image-placeholder">
                                            <?php
                                            $icon = '🪨';
                                            if ($material['category'] === 'Песок') $icon = '🏖️';
                                            elseif ($material['category'] === 'Щебень') $icon = '⛏️';
                                            elseif ($material['category'] === 'ПГС') $icon = '🌍';
                                            elseif ($material['category'] === 'ЦПС') $icon = '🏭';
                                            echo $icon;
                                            ?>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($material['name']); ?></td>
                                    <td><?php echo htmlspecialchars($material['category']); ?></td>
                                    <td><?php echo number_format($material['price'], 0, '', ' '); ?>₽/<?php echo htmlspecialchars($material['unit']); ?></td>
                                    <td>
                                        <div class="admin-row-actions">
                                        <a href="?tab=materials&edit=<?php echo $material['id']; ?>" class="admin-btn edit">Редактировать</a>
                                        <button class="admin-btn delete" onclick="deleteMaterial(<?php echo $material['id']; ?>)">Удалить</button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php elseif ($activeTab === 'requests'): ?>
                    <h2>Заявки с формы обратной связи</h2>
                    <div class="admin-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Имя</th>
                                    <th>Email</th>
                                    <th>Телефон</th>
                                    <th>Сообщение</th>
                                    <th>Дата</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($contactRequests as $request): ?>
                                <tr>
                                    <td>#<?php echo $request['id']; ?></td>
                                    <td><?php echo htmlspecialchars($request['name']); ?></td>
                                    <td><?php echo htmlspecialchars($request['email']); ?></td>
                                    <td><?php echo htmlspecialchars($request['phone'] ?: '-'); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars($request['message'])); ?></td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($request['created'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($contactRequests)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #718096;">Заявок пока нет</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php elseif ($activeTab === 'users'): ?>
                    <h2>Пользователи</h2>
                    <div class="admin-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Имя</th>
                                    <th>Email</th>
                                    <th>Компания</th>
                                    <th>Роль</th>
                                    <th>Дата регистрации</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['company'] ?? '-'); ?></td>
                                    <td><?php echo $user['role'] === 'admin' ? 'Админ' : 'Пользователь'; ?></td>
                                    <td><?php echo $user['created']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function() {
                const orderId = this.dataset.orderId;
                const status = this.value;
                
                fetch('../handler.php?action=update_order_status', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `order_id=${orderId}&status=${status}`
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        alert('Статус обновлен');
                    } else {
                        alert(data.message);
                    }
                });
            });
        });

        function deleteOrder(orderId) {
            if (!confirm('Вы уверены, что хотите удалить этот заказ?')) return;
            
            fetch('../handler.php?action=delete_order', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `order_id=${orderId}`
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message);
                }
            });
        }

        function showAddMaterialForm() {
            document.getElementById('materialFormContainer').style.display = 'block';
            document.getElementById('formAction').value = 'add_material';
            document.getElementById('materialId').value = '';
            document.getElementById('materialForm').reset();
            document.getElementById('preview').style.display = 'none';
        }

        document.getElementById('materialForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const action = document.getElementById('formAction').value;
            
            fetch('../handler.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    alert(action === 'update_material' ? 'Товар обновлен' : 'Товар добавлен');
                    location.href = '?tab=materials';
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка: ' + error.message);
            });
        });

        function deleteMaterial(materialId) {
            if (!confirm('Вы уверены, что хотите удалить этот товар?')) return;
            
            fetch('../handler.php?action=delete_material', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `material_id=${materialId}`
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message);
                }
            });
        }
    </script>
</body>
</html>
