$(document).ready(function(){
    // Initialize the image carousel with Slick
    $('.image-slider').slick({
        dots: true,
        arrows: true,
        autoplay: true,
        autoplaySpeed: 3000,
        fade: false,  // Ensure images transition smoothly
        speed: 1000,
        cssEase: 'ease-in-out',
    });
});
