<?php
declare(strict_types=1);

/**
 * Customer Product Reviews & Ratings API Endpoint
 *
 * GET  /api/reviews.php?product_id=... -> Fetch approved reviews & rating summary
 * POST /api/reviews.php                -> Submit genuine customer rating & comment (validated + CSRF + rate limited)
 */
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-cache, must-revalidate');

try {
    $app = \Core\Application::getInstance();
    if (!$app) {
        throw new \RuntimeException('Application bootstrap unavailable.');
    }
    /** @var \Core\Database\Connection $conn */
    $conn = $app->make(\Core\Database\Connection::class);
    $pdo = $conn->pdo();
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to access review service.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $productId = isset($_GET['product_id']) ? (int) $_GET['product_id'] : 0;
    if ($productId <= 0) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
        exit;
    }

    $sumStmt = $pdo->prepare(
        "SELECT COALESCE(ROUND(AVG(rating), 1), 0) AS avg_rating, COUNT(*) AS total_count
         FROM product_reviews
         WHERE product_id = :pid AND status = 'approved'"
    );
    $sumStmt->execute([':pid' => $productId]);
    $summary = $sumStmt->fetch(\PDO::FETCH_ASSOC) ?: ['avg_rating' => 0, 'total_count' => 0];

    echo json_encode([
        'success' => true,
        'summary' => [
            'avg'   => round((float) $summary['avg_rating'], 1),
            'count' => (int) $summary['total_count'],
        ],
        'reviews' => get_product_reviews($productId, 50),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// Parse JSON or form-encoded payload
$rawBody = file_get_contents('php://input');
$data = $_POST;
if (empty($data) && is_string($rawBody) && trim($rawBody) !== '') {
    $decoded = json_decode($rawBody, true);
    if (is_array($decoded)) {
        $data = $decoded;
    }
}

// Verify Storefront CSRF token
$sessionToken = $app->session()->csrfToken();
$submittedToken = trim((string) ($data['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
if ($submittedToken === '' || !hash_equals($sessionToken, $submittedToken)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid or expired security token. Please refresh and try again.']);
    exit;
}

$productId = isset($data['product_id']) ? (int) $data['product_id'] : 0;
$reviewerName = trim((string) ($data['reviewer_name'] ?? ''));
$reviewerEmail = trim((string) ($data['reviewer_email'] ?? ''));
$rating = isset($data['rating']) ? (int) $data['rating'] : 0;
$reviewTitle = trim((string) ($data['review_title'] ?? ''));
$reviewText = trim((string) ($data['review_text'] ?? ''));

if ($productId <= 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Missing or invalid product ID.']);
    exit;
}

$prodCheck = $pdo->prepare("SELECT id FROM products WHERE id = :id AND status = 'active' LIMIT 1");
$prodCheck->execute([':id' => $productId]);
if (!$prodCheck->fetchColumn()) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Product not found or currently inactive.']);
    exit;
}

if ($reviewerName === '' || mb_strlen($reviewerName) < 2 || mb_strlen($reviewerName) > 100) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter your name (2 to 100 characters).']);
    exit;
}

if ($reviewerEmail !== '' && (!filter_var($reviewerEmail, FILTER_VALIDATE_EMAIL) || mb_strlen($reviewerEmail) > 180)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address or leave it blank.']);
    exit;
}

if ($rating < 1 || $rating > 5) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please select a star rating between 1 and 5.']);
    exit;
}

if (mb_strlen($reviewTitle) > 160) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Review title must be under 160 characters.']);
    exit;
}

if ($reviewText === '' || mb_strlen($reviewText) < 5 || mb_strlen($reviewText) > 1500) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please share a review comment between 5 and 1,500 characters.']);
    exit;
}

// Rate limit: max 3 submissions per IP in 10 minutes
$ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
$ipHash = hash('sha256', $ip . '|jarwaya_review_rl');
$rlStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM product_reviews WHERE ip_hash = :iph AND created_at >= (NOW() - INTERVAL 10 MINUTE)'
);
$rlStmt->execute([':iph' => $ipHash]);
if ((int) $rlStmt->fetchColumn() >= 3) {
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Too many reviews submitted recently. Please wait a few minutes before submitting another.']);
    exit;
}

$insStmt = $pdo->prepare(
    "INSERT INTO product_reviews (product_id, reviewer_name, reviewer_email, rating, review_title, review_text, status, ip_hash)
     VALUES (:pid, :rname, :remail, :rating, :rtitle, :rtext, 'approved', :iph)"
);
$insStmt->execute([
    ':pid'    => $productId,
    ':rname'  => $reviewerName,
    ':remail' => $reviewerEmail !== '' ? $reviewerEmail : null,
    ':rating' => $rating,
    ':rtitle' => $reviewTitle !== '' ? $reviewTitle : null,
    ':rtext'  => $reviewText,
    ':iph'    => $ipHash,
]);

$newId = (int) $pdo->lastInsertId();

$sumStmt = $pdo->prepare(
    "SELECT COALESCE(ROUND(AVG(rating), 1), 0) AS avg_rating, COUNT(*) AS total_count
     FROM product_reviews
     WHERE product_id = :pid AND status = 'approved'"
);
$sumStmt->execute([':pid' => $productId]);
$summary = $sumStmt->fetch(\PDO::FETCH_ASSOC) ?: ['avg_rating' => $rating, 'total_count' => 1];

echo json_encode([
    'success' => true,
    'message' => 'Thank you! Your review has been published.',
    'summary' => [
        'avg'   => round((float) $summary['avg_rating'], 1),
        'count' => (int) $summary['total_count'],
    ],
    'review' => [
        'id'           => $newId,
        'product_id'   => $productId,
        'reviewer_name' => $reviewerName,
        'rating'       => $rating,
        'review_title' => $reviewTitle !== '' ? $reviewTitle : null,
        'review_text'  => $reviewText,
        'created_at'   => date('Y-m-d H:i:s'),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
