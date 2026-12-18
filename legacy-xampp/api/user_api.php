<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-HTTP-Method-Override');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../class/user.php';

function respond($status, $payload, $httpCode = 200) {
    http_response_code($httpCode);
    echo json_encode(array_merge(['status' => $status], $payload));
    exit;
}

function requestMethod() {
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    if ($method === 'POST') {
        $override = $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? ($_POST['_method'] ?? ($_GET['_method'] ?? null));
        if ($override) {
            $upper = strtoupper(trim((string) $override));
            if (in_array($upper, ['PUT', 'PATCH', 'DELETE'], true)) {
                return $upper;
            }
        }
    }
    return $method;
}

function requestData() {
    if (!empty($_POST)) {
        return $_POST;
    }

    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }

    $data = json_decode($raw, true);
    if (is_array($data)) {
        return $data;
    }

    parse_str($raw, $parsed);
    return is_array($parsed) ? $parsed : [];
}

function profileData(array $data, ?array $allowedFields = null) {
    $fields = $allowedFields ?? User::getFields();
    $profile = [];
    foreach ($fields as $field) {
        if ($field === 'profile_picture') {
            continue;
        }
        if (array_key_exists($field, $data)) {
            $profile[$field] = trim((string) $data[$field]);
        }
    }
    return $profile;
}

function currentPhotoFile() {
    $root = __DIR__ . '/..';
    $candidates = glob($root . '/profile-photo.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) ?: [];
    if (!empty($candidates)) {
        usort($candidates, function ($a, $b) {
            return filemtime($b) <=> filemtime($a);
        });
        return $candidates[0];
    }

    $fallback = $root . '/profile.png';
    if (is_file($fallback)) {
        return $fallback;
    }

    return null;
}

function currentPhoto() {
    $file = currentPhotoFile();
    if ($file && is_file($file)) {
        return basename($file) . '?updated=' . filemtime($file);
    }
    return '';
}

function uploadedPhotoFile() {
    foreach (['profile_photo', 'profile_picture', 'photo'] as $key) {
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] !== UPLOAD_ERR_NO_FILE) {
            return $_FILES[$key];
        }
    }
    return null;
}

function savePhotoIfChanged() {
    $file = uploadedPhotoFile();
    if ($file === null) {
        return ['changed' => false, 'filename' => null, 'photo' => currentPhoto()];
    }

    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > 5 * 1024 * 1024) {
        respond('error', ['message' => 'The profile photo must be smaller than 5 MB.'], 400);
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        respond('error', ['message' => 'The profile photo upload failed.'], 400);
    }

    $imageInfo = getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        respond('error', ['message' => 'The uploaded file must be an image.'], 400);
    }

    $extensions = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_GIF => 'gif',
        IMAGETYPE_WEBP => 'webp'
    ];
    if (!isset($extensions[$imageInfo[2]])) {
        respond('error', ['message' => 'Use a JPG, PNG, GIF, or WebP image.'], 400);
    }

    $existingFile = currentPhotoFile();
    $uploadedHash = hash_file('sha256', $file['tmp_name']);
    if ($existingFile && is_file($existingFile)) {
        $existingHash = hash_file('sha256', $existingFile);
        if ($uploadedHash !== false && $uploadedHash === $existingHash) {
            return [
                'changed' => false,
                'filename' => basename($existingFile),
                'photo' => currentPhoto()
            ];
        }
    }

    $photoName = 'profile-photo.' . $extensions[$imageInfo[2]];
    $root = __DIR__ . '/..';
    $destination = $root . '/' . $photoName;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        respond('error', ['message' => 'The profile photo could not be saved.'], 500);
    }

    $existingPhotos = glob($root . '/profile-photo.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) ?: [];
    foreach ($existingPhotos as $existingPhoto) {
        if (basename($existingPhoto) !== $photoName && is_file($existingPhoto)) {
            @unlink($existingPhoto);
        }
    }

    clearstatcache(true, $destination);
    return [
        'changed' => true,
        'filename' => $photoName,
        'photo' => $photoName . '?updated=' . filemtime($destination)
    ];
}

function resolveItemId($categoryKey, array $request) {
    $config = User::getTableCategoryConfig($categoryKey);
    $pk = $config['pk'];
    foreach ([$_GET[$pk] ?? null, $_GET['item_id'] ?? null, $_GET['id'] ?? null, $request[$pk] ?? null, $request['item_id'] ?? null, $request['id'] ?? null] as $candidate) {
        if ($candidate !== null && $candidate !== '') {
            return $candidate;
        }
    }
    return null;
}

function handleTableCategoryRequest(User $user, string $method, string $categoryKey, array $request) {
    $itemId = resolveItemId($categoryKey, $request);
    $action = strtolower(trim((string) ($request['action'] ?? '')));

    if ($method === 'DELETE' || ($method === 'POST' && $action === 'delete')) {
        if ($itemId === null) {
            respond('error', ['message' => "An item ID is required to delete from $categoryKey."], 422);
        }
        $deleted = $user->deleteCategoryItem($categoryKey, $itemId);
        if (!$deleted) {
            respond('error', ['message' => 'Item not found.'], 404);
        }
        respond('success', [
            'message' => ucfirst($categoryKey) . ' item deleted.',
            'changed' => true,
            'category' => $categoryKey,
            'items' => $user->getCategoryItems($categoryKey)
        ]);
    }

    if ($itemId !== null) {
        $result = $user->updateCategoryItem($categoryKey, $itemId, $request);
        if ($result === null) {
            respond('error', ['message' => 'Item not found.'], 404);
        }
        $changed = !empty($result['changed_fields']);
        respond('success', [
            'message' => $changed ? ucfirst($categoryKey) . ' updated.' : 'No changes detected.',
            'changed' => $changed,
            'changed_fields' => $result['changed_fields'],
            'category' => $categoryKey,
            'item' => $result['item'],
            'items' => $user->getCategoryItems($categoryKey)
        ]);
    }

    if ($method === 'PUT' || $method === 'PATCH') {
        respond('error', ['message' => "An item ID is required to update $categoryKey."], 422);
    }

    $created = $user->addCategoryItem($categoryKey, $request);
    respond('success', [
        'message' => ucfirst($categoryKey) . ' item added.',
        'changed' => true,
        'category' => $categoryKey,
        'item' => $created,
        'items' => $user->getCategoryItems($categoryKey)
    ], 201);
}

function handleProfileUpdate(User $user, array $existing, array $incomingFields, ?string $categoryKey) {
    $targetId = $existing['id'];
    $changedFields = $user->updateChangedFields($targetId, $existing, $incomingFields);

    $photoResult = ['changed' => false, 'filename' => null, 'photo' => currentPhoto()];
    if ($categoryKey === null || $categoryKey === 'profile_picture') {
        $photoResult = savePhotoIfChanged();
        $photoFilename = $photoResult['filename'];
        if ($photoFilename !== null) {
            $photoChangedInDb = $user->updateChangedFields(
                $targetId,
                $user->getUserById($targetId),
                ['profile_picture' => $photoFilename]
            );
            $changedFields = array_values(array_unique(array_merge($changedFields, $photoChangedInDb)));
        }
        if ($photoResult['changed'] && !in_array('profile_picture', $changedFields, true)) {
            $changedFields[] = 'profile_picture';
        }
    }

    $updatedProfile = $user->getUserById($targetId);
    $anythingChanged = !empty($changedFields) || $photoResult['changed'];
    $categoryLabel = $categoryKey ? ucfirst(str_replace('_', ' ', $categoryKey)) : 'Profile';

    respond('success', [
        'message' => $anythingChanged ? $categoryLabel . ' updated.' : 'No changes detected.',
        'changed' => $anythingChanged,
        'changed_fields' => $changedFields,
        'photo_changed' => $photoResult['changed'],
        'category' => $categoryKey,
        'profile' => $updatedProfile,
        'photo' => $photoResult['photo']
    ]);
}

try {
    $database = new Database();
    $user = new User($database->getConnection());
    $method = requestMethod();

    if ($method === 'GET') {
        $id = isset($_GET['id']) && $_GET['id'] !== '' ? $_GET['id'] : null;
        $categoryParam = isset($_GET['category']) && $_GET['category'] !== '' ? $_GET['category'] : null;

        if ($categoryParam !== null) {
            $categoryKey = User::resolveCategory($categoryParam);
            if ($categoryKey === null) {
                respond('error', ['message' => 'Unknown category.'], 422);
            }

            if (User::isTableCategory($categoryKey)) {
                $itemId = resolveItemId($categoryKey, $_GET);
                if ($itemId !== null) {
                    $item = $user->getCategoryItemById($categoryKey, $itemId);
                    if (!$item) {
                        respond('error', ['message' => 'Item not found.'], 404);
                    }
                    respond('success', [
                        'category' => $categoryKey,
                        'item' => $item,
                        'items' => $user->getCategoryItems($categoryKey)
                    ]);
                }
                respond('success', [
                    'category' => $categoryKey,
                    'items' => $user->getCategoryItems($categoryKey)
                ]);
            }

            $profile = $id === null ? $user->getPrimaryUser() : $user->getUserById($id);
            if ($id !== null && !$profile) {
                respond('error', ['message' => 'Profile not found.'], 404);
            }
            $fields = User::getFieldsForCategory($categoryKey);
            $data = [];
            foreach ($fields as $f) {
                $data[$f] = $profile[$f] ?? '';
            }
            respond('success', [
                'category' => $categoryKey,
                'data' => $data,
                'profile' => $profile ?: null,
                'photo' => currentPhoto()
            ]);
        }

        $profiles = $id === null ? $user->getAllUsers() : [$user->getUserById($id)];
        $profiles = array_values(array_filter($profiles));
        if ($id !== null && empty($profiles)) {
            respond('error', ['message' => 'Profile not found.'], 404);
        }

        respond('success', array_merge([
            'profiles' => $profiles,
            'photo' => currentPhoto()
        ], $user->getAllCategoriesData()));
    }

    if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
        $request = requestData();
        $categoryParam = $_GET['category'] ?? ($request['category'] ?? null);
        $categoryKey = null;
        $allowedFields = null;

        if ($categoryParam !== null && $categoryParam !== '') {
            $categoryKey = User::resolveCategory($categoryParam);
            if ($categoryKey === null) {
                respond('error', ['message' => 'Unknown category.'], 422);
            }
            if (User::isTableCategory($categoryKey)) {
                handleTableCategoryRequest($user, $method, $categoryKey, $request);
            }
            $allowedFields = User::getFieldsForCategory($categoryKey);
        }

        if ($method === 'DELETE') {
            $id = $_GET['id'] ?? ($request['id'] ?? null);
            if ($id === null || $id === '') {
                respond('error', ['message' => 'A profile ID is required.'], 422);
            }
            $deleted = $user->deleteUser($id);
            if (!$deleted) {
                respond('error', ['message' => 'Profile not found.'], 404);
            }
            respond('success', ['message' => 'Profile deleted.', 'changed' => true]);
        }

        $id = $_GET['id'] ?? ($request['id'] ?? null);
        $id = ($id !== null && $id !== '') ? $id : null;
        $incomingFields = profileData($request, $allowedFields);
        $hasUploadedPhoto = uploadedPhotoFile() !== null;

        if ($id !== null) {
            $existing = $user->getUserById($id);
            if (!$existing) {
                respond('error', ['message' => 'Profile not found.'], 404);
            }
            handleProfileUpdate($user, $existing, $incomingFields, $categoryKey);
        }

        $primary = $user->getPrimaryUser();
        $isPartialOrCategoryUpdate = $method === 'PUT' || $method === 'PATCH' || $categoryKey !== null
            || ($hasUploadedPhoto && empty($incomingFields['first_name']) && empty($incomingFields['last_name']))
            || ($primary && empty($incomingFields['first_name']) && empty($incomingFields['last_name']));

        if ($isPartialOrCategoryUpdate) {
            if ($primary) {
                handleProfileUpdate($user, $primary, $incomingFields, $categoryKey);
            }

            if ($categoryKey === 'profile_picture' || ($hasUploadedPhoto && empty($incomingFields))) {
                $photoResult = savePhotoIfChanged();
                respond('success', [
                    'message' => $photoResult['changed'] ? 'Profile photo updated.' : 'No changes detected.',
                    'changed' => $photoResult['changed'],
                    'changed_fields' => $photoResult['changed'] ? ['profile_picture'] : [],
                    'photo_changed' => $photoResult['changed'],
                    'category' => 'profile_picture',
                    'profile' => null,
                    'photo' => $photoResult['photo']
                ]);
            }

            if ($categoryKey !== null || $method === 'PATCH') {
                $photoResult = ($categoryKey === null || $categoryKey === 'profile_picture')
                    ? savePhotoIfChanged()
                    : ['changed' => false, 'filename' => null, 'photo' => currentPhoto()];
                if ($photoResult['filename']) {
                    $incomingFields['profile_picture'] = $photoResult['filename'];
                }
                $newId = $user->addUser($incomingFields);
                $created = $user->getUserById($newId);
                respond('success', [
                    'message' => ($categoryKey ? ucfirst(str_replace('_', ' ', $categoryKey)) : 'Profile') . ' saved.',
                    'changed' => true,
                    'changed_fields' => array_keys($incomingFields),
                    'photo_changed' => $photoResult['changed'],
                    'category' => $categoryKey,
                    'profile' => $created,
                    'photo' => $photoResult['photo']
                ], 201);
            }

            respond('error', ['message' => 'A profile ID is required.'], 422);
        }

        if (empty($incomingFields['first_name']) || empty($incomingFields['last_name'])) {
            respond('error', ['message' => 'First name and last name are required.'], 422);
        }

        $photoResult = savePhotoIfChanged();
        if ($photoResult['filename']) {
            $incomingFields['profile_picture'] = $photoResult['filename'];
        }
        $newId = $user->addUser($incomingFields);
        $created = $user->getUserById($newId);
        respond('success', [
            'message' => 'Profile created.',
            'changed' => true,
            'changed_fields' => array_keys($incomingFields),
            'photo_changed' => $photoResult['changed'],
            'category' => $categoryKey,
            'profile' => $created,
            'photo' => $photoResult['photo']
        ], 201);
    }

    respond('error', ['message' => 'Unsupported request method.'], 405);
} catch (InvalidArgumentException $exception) {
    respond('error', ['message' => $exception->getMessage()], 422);
} catch (Throwable $exception) {
    respond('error', ['message' => 'Database request failed.', 'error' => $exception->getMessage()], 500);
}
