<?php
require './DbConnector.php'; // Include your database connection file

function fetchFeedback($cardId) {
    // Initialize database connection
    $db = new DbConnector();
    $conn = $db->getConnection();

    // Prepare SQL query to fetch feedback
    $sql = "SELECT name, rating, comment FROM feedback WHERE card_id = :cardId";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':cardId', $cardId, PDO::PARAM_INT);
    $stmt->execute();

    // Fetch feedback data
    $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $feedbacks;
}

$cardId = isset($_GET['cardId']) ? intval($_GET['cardId']) : 0;

if ($cardId > 0) {
    $feedbacks = fetchFeedback($cardId);
} else {
    $feedbacks = [];
}
?>
