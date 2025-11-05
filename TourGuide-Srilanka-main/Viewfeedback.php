<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>View Feedback</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #007bff;
            color: #fff;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        #feedbackContainer {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .setup {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 20px;
        }
        .content {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .content h4 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }
        .content .fa-star {
            color: #ffcc00;
            margin-right: 5px;
        }
        .content .far.fa-star {
            color: #ddd;
        }
        p {
            text-align: left;
            margin: 0;
        }
        button {
            background-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin: 20px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Feedback</h1>
        <hr style="width:80%">
    </div>
    <div id="feedbackContainer">
        <?php
        require 'viewfeedbackprocess.php';

        if (!empty($feedbacks)) {
            foreach ($feedbacks as $feedback) {
                $name = htmlspecialchars($feedback['name']);
                $rating = intval($feedback['rating']);
                $comment = htmlspecialchars($feedback['comment']);

                echo '<div class="setup">
                        <div class="content">
                            <div>
                                <h4>' . $name . '</h4>
                            </div>
                            <div>';

                for ($i = 0; $i < 5; $i++) {
                    $starClass = ($i < $rating) ? 'fas fa-star' : 'far fa-star';
                    echo '<i class="' . $starClass . '"></i>';
                }

                echo '    </div>
                        </div>
                        <p>' . $comment . '</p>
                    </div>';
            }
        } else {
            echo '<p>No feedback found.</p>';
        }
        ?>
    </div>
    <button onclick="goBack()">Back</button>

    <script>
        function goBack() {
            window.parent.postMessage('closeModal', '*');
        }
    </script>
</body>
</html>
