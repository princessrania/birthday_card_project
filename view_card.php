<?php
include 'config.php';

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM cards WHERE id=$id");
$card = $result->fetch_assoc();
$images = json_decode($card['image_urls'], true);
?>
<!DOCTYPE html>
<html>
<head>
  <title>View Birthday Card</title>
  <link rel="stylesheet" href="assets/style.css">
  <style>
    /* Confetti canvas */
    #confetti {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 9999;
    }
  </style>
</head>
<body>
<canvas id="confetti"></canvas>

<div class="card" id="birthdayCard">
  <div class="front">
    <h1>Happy Birthday</h1>
    <div class="cake">🎂🎂🎂</div>
    <div class="balloons">🎈🎈🎈</div>
  </div>
  <div class="inside">
    <div class="left">
      <div class="slideshow-container">
        <?php foreach ($images as $index => $img): ?>
          <div class="slides fade">
            <img src="<?php echo $img; ?>" style="width:100%">
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="right">
      <p style="font-family: Fonte; font-size:12pt;"><?php echo nl2br($card['message']); ?></p>
    </div>
  </div>
</div>

<script src="assets/script.js"></script>
<script>
  // -------- Slideshow (auto) --------
  let slideIndex = 0;
  const slides = document.getElementsByClassName("slides");
  function showSlides() {
    for (let i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
    }
    slideIndex++;
    if (slideIndex > slides.length) { slideIndex = 1 }
    if (slides.length > 0) {
      slides[slideIndex-1].style.display = "block";
    }
    setTimeout(showSlides, 3000); // change every 3s
  }
  showSlides();

  // -------- Confetti (runs once) --------
  const confettiCanvas = document.getElementById('confetti');
  const ctx = confettiCanvas.getContext('2d');
  confettiCanvas.width = window.innerWidth;
  confettiCanvas.height = window.innerHeight;

  const confettiPieces = [];
  for (let i = 0; i < 150; i++) {
    confettiPieces.push({
      x: Math.random() * confettiCanvas.width,
      y: Math.random() * confettiCanvas.height - confettiCanvas.height,
      r: Math.random() * 6 + 4,
      d: Math.random() * 100,
      color: `hsl(${Math.random() * 360}, 100%, 50%)`,
      tilt: Math.random() * 10 - 10
    });
  }

  function drawConfetti() {
    ctx.clearRect(0, 0, confettiCanvas.width, confettiCanvas.height);
    confettiPieces.forEach((p) => {
      ctx.beginPath();
      ctx.fillStyle = p.color;
      ctx.arc(p.x, p.y, p.r, 0, Math.PI*2, true);
      ctx.fill();
    });
    updateConfetti();
  }

  function updateConfetti() {
    confettiPieces.forEach((p) => {
      p.y += Math.cos(p.d) + 1 + p.r/2;
      p.x += Math.sin(p.d);
      if (p.y > confettiCanvas.height) {
        p.y = -10;
        p.x = Math.random() * confettiCanvas.width;
      }
    });
  }

  let confettiInterval;
  function startConfetti() {
    confettiInterval = setInterval(drawConfetti, 20);
    setTimeout(() => clearInterval(confettiInterval), 5000); // run 5s only
  }

  // -------- Card Open Event --------
  document.getElementById("birthdayCard").addEventListener("click", function() {
    this.classList.toggle("open");
    startConfetti();
  });
</script>
</body>
</html>
