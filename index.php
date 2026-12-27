<?php
$active = 'Home';

include ("includes/header.php");

$show = 'Home';

?>

<div id="home">

    <div class="mySlides fade">
            <img src="upload/banner/1.svg" style="width:100%">
    </div>

    <div class="mySlides fade">
            <img src="upload/banner/2.svg" style="width:100%">
    </div>

    <div class="mySlides fade">
            <img src="upload/banner/3.svg" style="width:100%">
    </div>

    <br>

    <div class="text-center">
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
    </div>



    <div class="home-description mt-5 p-10">
        <h1>Our products</h1>
        <br>
        <h3>Have a look around</h3><br>
    </div>
   
    <div class="container row">
        <?php getproductrelation($show); ?>

        
    </div>


<script>
var slideIndex = 0;
showSlides();

function showSlides() {
    var i;
    var slides = document.getElementsByClassName("mySlides");
    var dots = document.getElementsByClassName("dot");
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }
    slideIndex++;
    if (slideIndex > slides.length) {
        slideIndex = 1
    }
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" show", "");
    }
    slides[slideIndex - 1].style.display = "block";
    dots[slideIndex - 1].className += " show";
    setTimeout(showSlides, 5000);
}

</script>

</body>

</html>

<?php
include ("includes/footer.php");

?>
