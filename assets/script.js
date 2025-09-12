document.getElementById("birthdayCard").addEventListener("click", function(){
    this.classList.toggle("flipped ")
    if (!this.classList.contains("flipped")){
        launchConfetti();
        this.classList.add("confetti-fired");
      }
    });

    function launchConfetti() {
      const duration = 3 * 1000;
      const end = Date.now() + duration;
        (function frame() {
            confetti({particleCount:5, angle: 60, spread: 55, origin: { x: 0 }});
            confetti({particleCount:5, angle: 120, spread: 55, origin: { x: 1 }});
            if (Date.now() < end) {
                requestAnimationFrame(frame);
            }
}());
    }
    let slideshowIndex = 0;
    let slideIntervals;

    function showSlidesAuto() {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        let dots = document.getElementsByClassName("dot");
        
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";  

        }
        slideshowIndex++;
        if (slideshowIndex > slides.length) {slideshowIndex = 1}

        for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" active", "");
        }
         
        slides[slideshowIndex-1].style.display = "block";  
        dots[slideshowIndex-1].className += " active";
        
        function plusSlides(n) {
            slideshowIndex += n-1;
            showSlidesAuto();
            resetInterval();
    
        }

        function resetInterval() {
            clearInterval(slideInterval);
            slideInterval= setInterval(showSlidesAuto, 4000); 
        }
        showSlidesAuto();
        slideIntervals = setInterval(showSlidesAuto, 4000);
    }