<?php
/**
 * functions.php - Helper functions for the portfolio website
 */

/**
 * Sanitize user input to prevent XSS and SQL injection
 * @param string $data - Input data
 * @return string - Sanitized data
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Redirect to a different page
 * @param string $url - The URL to redirect to
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Check if user is logged in (for admin pages)
 * @return bool - True if logged in, False otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Get the current page name (e.g., "index.php")
 * @return string - Current page filename
 */
function getCurrentPage() {
    return basename($_SERVER['PHP_SELF']);
}

/**
 * Display error/success messages
 * @param string $type - 'error' or 'success'
 * @param string $message - The message to display
 */
function displayMessage($type, $message) {
    $class = ($type == 'error') ? 'alert-danger' : 'alert-success';
    echo "<div class='alert $class alert-dismissible fade show' role='alert'>
            $message
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>";
}

/**
 * Get portfolio items from the database
 * @param PDO $db - Database connection
 * @param int $limit - Max number of items to fetch
 * @return array - Portfolio items
 */
function getPortfolioItems($db, $limit = 6) {
    $query = "SELECT * FROM portfolio_items ORDER BY created_at DESC LIMIT :limit";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get a single portfolio item by ID
 * @param PDO $db - Database connection
 * @param int $id - Portfolio item ID
 * @return array|null - Portfolio item or null if not found
 */
function getPortfolioItemById($db, $id) {
    $query = "SELECT * FROM portfolio_items WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Upload an image and return its path
 * @param array $file - $_FILES['image'] array
 * @param string $targetDir - Directory to save the image
 * @return string|false - Image path or false on failure
 */
function uploadImage($file, $targetDir = '../assets/images/portfolio/') {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    // Check if the file is an actual image
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        return false;
    }

    // Generate a unique filename
    $fileName = time() . '_' . basename($file['name']);
    $targetPath = $targetDir . $fileName;

    // Move the uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return 'assets/images/portfolio/' . $fileName;
    }

    return false;
}

/**
 * Delete an image file from the server
 * @param string $imagePath - Path to the image
 * @return bool - True if deleted, False otherwise
 */
function deleteImage($imagePath) {
    if (file_exists("../$imagePath")) {
        return unlink("../$imagePath");
    }
    return false;
}
?>