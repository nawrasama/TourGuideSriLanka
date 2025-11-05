<?php
require './DbConnector.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize the input values
    $cardId = filter_input(INPUT_POST, 'cardId', FILTER_SANITIZE_NUMBER_INT);
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $rating = filter_input(INPUT_POST, 'rating', FILTER_SANITIZE_NUMBER_INT);
    $comment = filter_input(INPUT_POST, 'comment', FILTER_SANITIZE_STRING);

    if ($cardId && $name && $rating && $comment) {
        try {
            // Create a new database connection
            $db = new DbConnector();
            $conn = $db->getConnection();

            // Prepare the SQL query
            $sql = "INSERT INTO feedback (card_id, name, rating, comment) VALUES (:cardId, :name, :rating, :comment)";
            $stmt = $conn->prepare($sql);

            // Bind the parameters
            $stmt->bindParam(':cardId', $cardId);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':rating', $rating);
            $stmt->bindParam(':comment', $comment);

            // Execute the query
            if ($stmt->execute()) {
                // Redirect to the Viewfeedback.php page with cardId parameter
                header('Location: Viewfeedback.php?cardId=' . $cardId);
                exit(); // Ensure no further code is executed
            } else {
                echo "Error: Could not submit feedback.";
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Invalid input.";
    }
} else {
    echo "Invalid request.";
}
?>
