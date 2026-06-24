<?php
declare(strict_types=1);

/**
 * Global helper functions.
 */

/**
 * Strip whitespace, slashes, and encode HTML entities.
 */
function sanitize(string $data): string
{
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Redirect to a relative path under BASE_PATH.
 */
function redirect(string $path): never
{
    header('Location: ' . BASE_PATH . $path);
    exit;
}

/**
 * Send a JSON response and terminate.
 */
function jsonResponse(mixed $data, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

/**
 * Render Bootstrap alert for an array of error messages.
 */
function renderErrors(array $errors): string
{
    if (empty($errors)) return '';
    $html = '<div class="alert alert-danger"><ul class="mb-0">';
    foreach ($errors as $error) {
        $html .= '<li>' . sanitize($error) . '</li>';
    }
    return $html . '</ul></div>';
}

/**
 * Render Bootstrap success alert.
 */
function renderSuccess(string $message): string
{
    return '<div class="alert alert-success">' . sanitize($message) . '</div>';
}
