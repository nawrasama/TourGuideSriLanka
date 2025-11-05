<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourism Information System</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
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
        <img src="../images/srilanka.jpg" alt="headerimage" width="100%" height="200px" class="bgimage">
<!--        <img src="./images/tourist.jpg" alt="icon" width="100px" height="100px" class="icon">-->
        <h1>Tourist Places</h1>
    </div>
<div class="container">
     
    <div><button class="btn" onclick="location.href='./Western.php'" >Western Province</button></div>
    <div><button class="btn" onclick="location.href='./NorthCentral.php'">North Central Province</button></div>
    <div><button class="btn" onclick="location.href='./Eastern.php'">Eastern Province</button></div>
    <div><button class="btn" onclick="location.href='./Central.php'">Central Province</button></div>
    <div><button class="btn" onclick="location.href='./Nothern.php'">Nothern Province</button></div>
    <div><button class="btn" onclick="location.href='./Southern.php'">Sourthern Province</button></div>
    <div><button class="btn" onclick="location.href='./NorthWestern.php'">North Western Province</button></div>
    <div><button class="btn" onclick="location.href='./Sabragamuwa.php'">Sabragamuwa Province</button></div>
    <div><button class="btn" onclick="location.href='./Uva.php'">Uva Province</button></div>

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

</body>
</html>