<?php
// upload.php

function uploadProfilePicture($file) {

    if ($file['error'] === 4) {
        return ['error' => 'No file selected'];
    }

    if ($file['error'] !== 0) {
        return ['error' => 'Upload failed. Code: ' . $file['error']];
    }

    $maxSize = 2 * 1024 * 1024;

    if ($file['size'] > $maxSize) {
        return ['error' => 'File too big! Max 2MB only.'];
    }

    // 🔐 Better type check (SECURE)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $fileType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];

    if (!in_array($fileType, $allowedTypes)) {
        return ['error' => 'Only JPG, PNG, GIF allowed!'];
    }

    if (!is_dir('uploads/profiles')) {
        mkdir('uploads/profiles', 0755, true);
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = 'profile_' . uniqid() . '.' . $extension;

    $destination = 'uploads/profiles/' . $newName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $newName];
    }

    return ['error' => 'Failed to save file'];
}