<?php

// Отключаем вывод ошибок в браузер (для продакшена)
error_reporting(0);

// Проверяем, была ли отправлена форма
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Проверяем, заполнено ли поле file_name
    if (empty($_POST['file_name'])) {
        header('Location: index.html'); // Редирект на форму
        exit;
    }
    
    $fileName = trim($_POST['file_name']);
    
    // Проверяем, был ли загружен файл
    if (!isset($_FILES['content']) || $_FILES['content']['error'] !== UPLOAD_ERR_OK) {
        header('Location: index.html'); // Редирект на форму
        exit;
    }
    
    // Получаем данные о загруженном файле
    $fileTmpPath = $_FILES['content']['tmp_name'];
    $fileSize = $_FILES['content']['size'];
    
    // Определяем путь для сохранения файла
    $uploadDir = 'upload/';
    $finalPath = $uploadDir . $fileName;
    
    // Создаем директорию, если её нет
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Перемещаем файл из временной директории в целевую
    if (move_uploaded_file($fileTmpPath, $finalPath)) {
        // Выводим информацию о сохраненном файле
        echo '<h2>Файл успешно загружен!</h2>';
        echo '<p><strong>Полный путь:</strong> ' . realpath($finalPath) . '</p>';
        echo '<p><strong>Размер файла:</strong> ' . number_format($fileSize, 0, '', ' ') . ' байт</p>';
    } else {
        echo '<h2>Ошибка при сохранении файла!</h2>';
    }
    
} else {
    // Если запрос не POST — редирект на форму
    header('Location: index.html');
    exit;
}