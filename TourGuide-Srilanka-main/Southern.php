<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Southern Province</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./common.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .blur {
            filter: blur(5px);
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            width: 50%;
            height: 50%;
        }
        .modal-content iframe {
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
        <a class="navbar-brand" href="#">
            <img src="../images/tourist.jpg" alt="TourGuide Logo">
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="../home/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="../destination/destination.php">Destinations</a></li>
                <li class="nav-item"><a class="nav-link" href="../hotels/hotelBooking.html">Hotels</a></li>
                <li class="nav-item"><a class="nav-link" href="../indexNews.php">Tavel News</a></li>
                 
            </ul>
        </div>

    </nav>

    <div class="header">
        <!-- <img src="./images/tourist.jpg" alt="icon" width="100px" height="100px"> -->
        <h2>SOUTHERN PROVINCE</h2>
    </div>
    <div class="container">
        <?php
        session_start();
        
        require './DbConnector.php';

        $db = new DbConnector();
        $conn = $db->getConnection();

        $sql = "SELECT id, title, description, image FROM cards WHERE province='southern'";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($result) {
            foreach ($result as $row) {
                echo '<div id="card' . $row["id"] . '" class="content">';
                echo '<img src="..' . $row["image"] . '" class="image">';
                echo '<h2>' . $row["title"] . '</h2>';
                echo '<p>' . $row["description"] . '</p>';
                echo '<div class="btn">';
                echo '<button onclick="openModal(\'Viewfeedback.php\', \'' . $row["id"] . '\')">View Feedback</button>';
                echo '<button onclick="openModal(\'AddFeedback.php\', \'' . $row["id"] . '\')">Add Feedback</button>';
               
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo "0 results";
        }
        ?>
    </div>

    <footer>
  <div class="det">
    <div class="left box">
      <div class="upper">
        <div class="topic">About us</div><br>
        <p>We are Sri Lanka's No. 1 Tourism services provider. Join us and make your holiday an unforgettable memory in your life. So find us and Plan Your Dream Holiday.</p>
      </div><br>
      <div class="lower">
        <div class="topic">Contact us</div><br>
        
          <a href="#"><img src="../images/call.png" style="height: 20px; width: 25px; border-radius: 2px;"> 011-2349875</a>
        <br>
        
          <a href="#"><img src="../images/email.jpeg" style="height: 20px; width: 25px; border-radius: 2px;"> tour@gmail.com</a>
       
          
      </div>
    </div>
    <div class="middle box">
      <div class="topic">Quick Links</div><br>
      <div><a href="https://www.tourismmin.gov.lk/">Ministry of Tourism</a></div>
      <div><a href="https://www.airport.lk/">Sri Lankan Airport & Aviation Service</a></div>
      <div><a href="https://meetinsrilanka.com/">Sri Lankan Tourism Convention Bureau</a></div>
      <div><a href="https://eta.gov.lk/slvisa/">Tourist Hotels Association of Sri Lanka</a></div>
      <div><a href="https://www.thasl.lk/">Electronic Travel Authorization System</a></div>
      <div><a href="https://www.sltda.gov.lk/">Sri Lankan Tourism Development Authority</a></div>
    </div>
    
</footer>

<div id="modal" class="modal">
        <div class="modal-content">
            <iframe id="modalFrame" src="" frameborder="0"></iframe>
        </div>
    </div>

    <script>
        function openModal(page, id) {
            document.body.classList.remove('blur');
            document.getElementById('modal').style.display = 'flex';
            document.getElementById('modalFrame').src = page + '?cardId=' + id;
        }

        window.addEventListener('message', function (event) {
            if (event.data === 'closeModal') {
                document.getElementById('modal').style.display = 'none';
                document.body.classList.remove('blur');
            }
        });
    </script>
</body>
</html>
