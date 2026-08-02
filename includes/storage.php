<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function sdma_root_path(): string
{
    return dirname(__DIR__);
}

function sdma_prepare_storage(): void
{
    $directories = [
        sdma_root_path() . '/data',
        sdma_root_path() . '/uploads',
        sdma_root_path() . '/uploads/gallery',
    ];

    foreach ($directories as $directory) {
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }
    }
}

function sdma_data_path(string $file = ''): string
{
    $path = sdma_root_path() . '/data';
    if ($file !== '') {
        $path .= '/' . ltrim($file, '/');
    }

    return $path;
}

function sdma_upload_path(string $folder = ''): string
{
    $path = sdma_root_path() . '/uploads';
    if ($folder !== '') {
        $path .= '/' . ltrim($folder, '/');
    }

    return $path;
}

function sdma_read_json(string $file, array $default = []): array
{
    sdma_prepare_storage();
    $path = sdma_data_path($file);

    if (!file_exists($path)) {
        return $default;
    }

    $contents = file_get_contents($path);
    if ($contents === false || trim($contents) === '') {
        return $default;
    }

    $decoded = json_decode($contents, true);
    return is_array($decoded) ? $decoded : $default;
}

function sdma_write_json(string $file, array $data): bool
{
    sdma_prepare_storage();
    $path = sdma_data_path($file);

    return file_put_contents(
        $path,
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    ) !== false;
}

function sdma_sort_items_desc(array $items): array
{
    usort($items, static function (array $left, array $right): int {
        return strcmp($right['created_at'] ?? '', $left['created_at'] ?? '');
    });

    return $items;
}

function sdma_admins(): array
{
    return sdma_read_json('admins.json');
}

function sdma_save_admins(array $admins): bool
{
    return sdma_write_json('admins.json', $admins);
}

function sdma_admin_count(): int
{
    return count(sdma_admins());
}

function sdma_seed_admin(string $username, string $password, string $displayName): array
{
    $admins = sdma_admins();
    if (!empty($admins)) {
        return ['ok' => false, 'message' => 'An admin account already exists.'];
    }

    $admin = [
        'id' => 1,
        'display_name' => $displayName,
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d H:i:s'),
    ];

    $admins[] = $admin;

    if (!sdma_save_admins($admins)) {
        return ['ok' => false, 'message' => 'Unable to save the admin credential.'];
    }

    return ['ok' => true, 'admin' => $admin];
}

function sdma_find_admin_by_username(string $username): ?array
{
    foreach (sdma_admins() as $admin) {
        if (strcasecmp($admin['username'] ?? '', $username) === 0) {
            return $admin;
        }
    }

    return null;
}

function sdma_authenticate_admin(string $username, string $password): ?array
{
    $admin = sdma_find_admin_by_username($username);
    if (!$admin) {
        return null;
    }

    if (!password_verify($password, $admin['password_hash'] ?? '')) {
        return null;
    }

    return $admin;
}

function sdma_current_admin(): ?array
{
    return $_SESSION['sdma_admin'] ?? null;
}

function sdma_login_admin(array $admin): void
{
    $_SESSION['sdma_admin'] = [
        'id' => $admin['id'] ?? null,
        'display_name' => $admin['display_name'] ?? 'Admin',
        'username' => $admin['username'] ?? '',
    ];
}

function sdma_logout_admin(): void
{
    unset($_SESSION['sdma_admin']);
}

function sdma_require_admin(): void
{
    if (!sdma_current_admin()) {
        header('Location: login.php');
        exit;
    }
}

function sdma_set_flash(string $type, string $message): void
{
    $_SESSION['sdma_flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function sdma_pull_flash(): ?array
{
    if (!isset($_SESSION['sdma_flash'])) {
        return null;
    }

    $flash = $_SESSION['sdma_flash'];
    unset($_SESSION['sdma_flash']);

    return $flash;
}

function sdma_store_upload(string $field, string $folder = 'gallery'): array
{
    if (empty($_FILES[$field]['name']) || !is_uploaded_file($_FILES[$field]['tmp_name'])) {
        return ['ok' => false, 'message' => 'No image was uploaded.'];
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $extension = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions, true)) {
        return ['ok' => false, 'message' => 'Only JPG, PNG, GIF, and WEBP images are allowed.'];
    }

    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo ? finfo_file($fileInfo, $_FILES[$field]['tmp_name']) : null;
    if ($fileInfo) {
        finfo_close($fileInfo);
    }

    if ($mimeType === false || !in_array($mimeType, $allowedMimeTypes, true)) {
        return ['ok' => false, 'message' => 'The uploaded file is not a valid image.'];
    }

    sdma_prepare_storage();
    $fileName = uniqid('sdma_', true) . '.' . $extension;
    $relativePath = 'uploads/' . trim($folder, '/') . '/' . $fileName;
    $destination = sdma_upload_path($folder) . '/' . $fileName;

    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $destination)) {
        return ['ok' => false, 'message' => 'Unable to save the uploaded image.'];
    }

    return ['ok' => true, 'path' => $relativePath];
}

function sdma_news_items(): array
{
    return sdma_sort_items_desc(sdma_read_json('news.json'));
}

function sdma_save_news_items(array $items): bool
{
    return sdma_write_json('news.json', $items);
}

function sdma_gallery_items(): array
{
    return sdma_sort_items_desc(sdma_read_json('gallery.json'));
}

function sdma_save_gallery_items(array $items): bool
{
    return sdma_write_json('gallery.json', $items);
}

function sdma_job_items(): array
{
    return sdma_sort_items_desc(sdma_read_json('jobs.json'));
}

function sdma_save_job_items(array $items): bool
{
    return sdma_write_json('jobs.json', $items);
}

function sdma_next_item_id(array $items): int
{
    $maxId = 0;
    foreach ($items as $item) {
        $maxId = max($maxId, (int) ($item['id'] ?? 0));
    }

    return $maxId + 1;
}

function sdma_find_item_by_id(array $items, int $id): ?array
{
    foreach ($items as $item) {
        if ((int) ($item['id'] ?? 0) === $id) {
            return $item;
        }
    }

    return null;
}

function sdma_replace_item_by_id(array $items, int $id, array $replacement): array
{
    foreach ($items as $index => $item) {
        if ((int) ($item['id'] ?? 0) === $id) {
            $items[$index] = $replacement;
            break;
        }
    }

    return $items;
}

function sdma_delete_item_by_id(array $items, int $id): array
{
    return array_values(array_filter($items, static fn (array $item): bool => (int) ($item['id'] ?? 0) !== $id));
}
