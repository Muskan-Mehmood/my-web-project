<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Prizo</title>
  <link rel="icon" type="img/png" href="assets/images/logo-removebg-preview.png" >
  
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="loginstyle.css">
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  


   <style>



     .nav{

      width: 100%;
align-items: center;
display: flex;
 justify-content: space-between;  
margin: 0;
background-color:  white;
padding: 12px 20px;
box-sizing: border-box; 
/* flex-wrap: wrap; */
 
  
}
.logo
{
 /* flex: 1; */
 flex-shrink: 0;
  
} 

 .logo img{
  width: auto;
  height: 50px;
} 
.links{
  list-style: none;
  gap: 10px;
display: flex;
font-weight: bold;
/* flex: 2; */
flex: 0 1 auto;
margin: 0;
padding: 0;

}
.links a{
color: black;
align-items: center;
display: flex;
/* justify-content: space-between; */
gap: 6px;
margin: 0;
text-decoration: none;
padding: 10px;
font-family: inherit;

  transition: transform 0.3s ease, background-color 0.3s ease;
}
.links a i{
  margin-right: 6px;
  font-size: 16px;
}
.links li:nth-last-child(-n+2) a i {
  margin-right: 0;
}
.links a:hover{
  color: blue;
text-decoration: none;
 transform: scale(1.1);
}
.nav-icons{
  display: flex;
  gap: 20px;
  margin-left: 30px
}
.nav-icons a{
  color: black;
  font-size: 18px;
  transition: 0.3s;
}
.nav-icons a:hover{
  color: #00bfff;
  transform: scale(1.2);
}


.search-box {
  position: relative; /* needed for absolute button */
  display: flex;
  align-items: center;
  background-color: white;
  border-radius: 25px;
  overflow: hidden;
  padding: 2px 0; 

   /* flex: 1 1 200px; allow it to grow/shrink but minimum width */
  margin: 5px 10px;/* reduce padding so input fills container */
}
.search-box input {
  border-radius: 25px;       
  border: 2px solid #cdad7d;
  padding: 8px 35px 8px 15px; /* right padding for icon, left padding for text */
  font-size: 14px;
  outline: none;
 
}
.search-box button {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  border: none;
  background: none;
  cursor: pointer;
  color: #333;
  font-size: 16px;
}

.search-box button:hover {
  color: #00bfff;
}
.search-box input:focus {
  border-color: #00bfff;
  box-shadow: 0 0 5px rgba(0,191,255,0.5);
}

/* .getget-started-btn{
  background-color: #FFD700;
  color: black;
  border: none;
  border-radius: 35px;
  padding: 15px 18px;
  font-weight: bold;
  font-size: 14px;
  cursor: pointer;
  transition: all 0.3s ease;
  flex: 0 0 auto;
  
} */
.getget-started-btn:hover{
  background-color: #007acc;
  transform: scale(1.05);
  box-shadow: 0 0 10px rgba(0, 191, 255, 0.6);
} 
 
.header-links{
  display: flex; 
  align-items: center; 
  gap: 10px;
   justify-content: flex-end;
}
 

/* .hero-video{
 
  width: 100%;
  height: 380px;
  object-fit: cover;
  /* border-radius: 10px; */

@media (max-width: 768px) {
    .hero-video {
      width: 100%;
        height: auto;         /* Automatically adjusts */
        object-fit: contain;  /* No crop on mobile */
    }  
}
 *
 .hero-video{
  width: 100%;
  height: 480px;
  object-fit: cover;
}

@media (max-width: 768px) {
  .hero-video {
    height: auto;
    object-fit: contain;
  }
}


/* Hamburger */
.menu-toggle {
  font-size: 22px;
  cursor: pointer;
  display: none;
 
}
/* ===== NAV LINKS (Desktop default) ===== */
.mobile-links {
  display: flex;              /* SHOW on desktop */
  gap: 25px;
  list-style: none;
  align-items: center;
  margin-left: 30px;
}

.mobile-links li {
  padding: 0;
}

.mobile-links a {
  text-decoration: none;
  color: #333;
  font-weight: 500;
  font-size: 15px;
  transition: color 0.3s;
}

.mobile-links a:hover {
  color: #2575fc;
}

/* ===== Hamburger ===== */
.menu-toggle {
  font-size: 22px;
  cursor: pointer;
  display: none;              /* hidden on desktop */
}

/* ===== Mobile ===== */
@media (max-width: 768px) {

  .menu-toggle {
    display: block;
    margin-left: auto;
  }

  /* Hide links by default on mobile */
  .mobile-links {
    display: none;
    position: absolute;
    top: 65px;
    right: 15px;
    background: #fff;
    width: 180px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    border-radius: 8px;
    padding: 10px;
    flex-direction: column;
    gap: 0;
    z-index: 999;
  }

  /* Show when active */
  .mobile-links.active {
    display: block;
  }

  .mobile-links li {
    padding: 10px 0;
    text-align: center;
  }

  .search-box input {
    width: 90px;
    height: 30px;
  }
}

/* Mobile menu panel */
/* .mobile-links {
  display: none;
  position: absolute;
  top: 60px;
  right: 10px;
  background: #fff;
  width: 180px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  border-radius: 8px;
  padding: 10px;
   
}

.mobile-links li {
  list-style: none;
  padding: 8px 0;
}

.mobile-links a {
  text-decoration: none;
  color: #333;
}

/* ===== Mobile ===== *
@media (max-width: 768px) {

  .menu-toggle {
    display: block;
     margin-left: auto;
  }

  .search-box input {
    width: 90px;
    height: 30;
  } */

  .getget-started-btn {
    font-size: 12px;
    /* padding: 5px 8px; */
   
  /* font-size: 12px;      smaller text */
    padding: 12px 28px;   /* smaller button */
    /* border-radius: 10px; */
    white-space: nowrap;
    background-color: #FFD700;
  color: black;
  border: none;
   border-radius: 25px; 
 
  font-weight: bold;
 
  cursor: pointer;
  transition: all 0.3s ease;
  flex: 0 0 auto;
   text-decoration: none;
  
  }


 /* Responsive Navbar */ 
 /* .menu-toggle
  { font-size: 24px; 
    cursor: pointer; 
    color: black; }
     /* Mobile view (below 900px width) *
     @media (max-width: 768px)
      {.links
         { display: none; 
          position: fixed;/* fixed so it slides over content *
           top: 0; 
           right: -250px;  /* hidden off-screen initially *
           height: 100%; 
           width: 250px; 
           flex-direction: column; 
           padding: 60px 20px;
            background-color: #fff;
             box-shadow: -2px 0 5px rgba(0,0,0,0.2);
              transition: right 0.3s ease; z-index: 9999;
             } 
            }
             .links.active 
             { 
               display: flex; 
               right: 0;
             } 
             /* .links li { width: 100%; text-align: center; margin: 5px 0; } */ /* .links a { display: inline-flex; align-items: center; justify-content: center; font-size: 16px; width: 100%; } */ /* .links { transition: all 0.3s ease; }  
             .menu-toggle
              { 
                display: block;
               } */
  /* .nav { justify-content: space-between; padding: 10px 20px; } */
  /* .search-box, .getget-started-btn { */
    /* display: none; hide these for mobile */
  /* } */

 /*finish the code of header responsivness

/* Proper side margins */
.container {
  max-width: 1200px;   /* controls total content width */
  margin: 0 auto;      /* centers content horizontally */
  padding: 0 20px;     /* adds soft side space inside */
}

.tagline span {
  font-style: italic;
  font-size: 26px; /* optional */
  display: block;  /* so each line appears on its own */
  text-align: center;
}

/* only the bold one */
.tagline .highlight {
  font-weight: bold;
}

.start-section{
  padding:30px; 
  text-align:center; 
  
  font-size: 18px;
}

.howtostart{
  font-family:Times New Roman;
   font-weight:bold; 
  text-align:left; 
  font-size:28px;
}

/* === 3 Tutorial Videos Section === */

.video-slider-container { width: 100%;
   overflow: hidden;
    background-color: #fff0ce; 
    padding: 30px 2%; 
    position: relative; } 

.video-row { display: flex; 
  transition: transform 0.6s ease-in-out; } 
  
  .video-card { flex: 0 0 100%;
     max-width: 100%;
      box-sizing: border-box;
       text-align: center; } 


.tutorial-video { width: 80%;
   height: auto;
    border-radius: 10px;
     display: block; 
     margin: 0 auto; }


 .video-title { display: block;
   font-weight: bold; 
   font-size: 20px; 
   margin-top: 10px; } 

.video-subtitle { display: block;
   font-size: 17px; 
   color: #333; }

 .slider-dots { text-align: center; 
  margin-top: 15px; } 
  
  .dot { height: 12px; 
    width: 12px; margin: 0 6px;
     background-color: #bbb; 
     border-radius: 50%; 
     display: inline-block;
      cursor: pointer; 
      transition: background-color 0.3s ease; } 

 .dot.active { background-color: #ff9800; } /* Desktop: 3 videos in a row */ @media (min-width: 769px) {
   .video-row { transform: none !important; } 
   .video-card { flex: 1 1 30%; max-width: 30%; margin: 0 10px; } 
.slider-dots { display: none; } }
/* === Optional: Smooth Auto Scroll (Optional JavaScript) === */

.section-heading {


  font-family: 'Libre Baskerville', 'Open Sans', serif;
  text-align: left;
  font-size: 28px;
  margin: 10px 0;
}

.section-heading .bold-line {
  font-weight: bold;
}

  /* Product Row Layout */
/* Product Row: Scrollable row for products */
.products-section {
  overflow: hidden;
}

.product-slider {
  display: flex;
  gap: 25px;
  animation: scroll 20s linear infinite;
}


.product-card {
  flex: 0 0 100%;
  box-sizing: border-box;
  width: 100%;
}

/* Keep image size fixed */
.product-card img {
  width: 220px;
  height: 220px;
  object-fit: cover;
  border-radius: 10px;
  margin: 0 auto;
  display: block;
}

.products-section { background-color:white; padding: 40px 0; text-align: center; overflow: hidden; } /* Container for products */
/* .product-slider {
  display: flex;
  animation: scroll 20s linear infinite;
}
 .product-slider { display: flex; gap: 25px; justify-content: center; align-items: flex-start; transition: transform 0.8s ease-in-out; } Individual Product Card */
  .product-card { border-radius: 0; padding: 20px; width: 260px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; flex: 0 0 260px; } 
  .product-card:hover { transform: translateY(-5px); box-shadow: 0 6px 14px rgba(0,0,0,0.2); }
   .product-card img { width: 200px; height: 200px; object-fit: cover; border-radius: 8px; } /* Price Colors */ 
  .price { font-weight: bold; } 
  .price.green { color: green; } .price.black { color: black; } /* Shop Now Button */
   .shopnowbutton { background-color: green; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; transition: background 0.3s ease; } 
   .shopnowbutton:hover { background-color: #0b750b; } /* MOBILE VIEW — one card per view */ @media (max-width: 768px) {
     .product-slider { overflow-x: hidden; } 
.product-card { min-width: 100%; max-width: 100%; margin: 0 auto; } }
.dots {
  text-align: center;
  margin-top: 12px;
}

.dot {
  display: inline-block;
  width: 10px;
  height: 10px;
  margin: 4px;
  background-color: #ccc;
  border-radius: 50%;
  cursor: pointer;
  transition: background-color 0.3s;
}

.dot.active {
  background-color: #333;
}

@keyframes scroll {
  0% {
    transform: translateX(0);
  }
  100% {
    transform: translateX(-50%);
  }
}
@media (max-width: 768px) {
  .product-slider {
    animation: scrollMobile 18s linear infinite;
  }

  .product-card {
    flex: 0 0 90%;
    margin: 0 5%;
  }

  @keyframes scrollMobile {
    0% {
      transform: translateX(0);
    }
    100% {
      transform: translateX(-100%);
    }
  }
}
  
/*finish the product show in one row */

.contact-form {
  display: flex;
  justify-content: center;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  width: 100%;
  padding: 10px;
}

.input-box {
  flex: 1 1 250px;
  min-width: 200px;
  padding: 12px 18px;
  border: 1px solid #aaa;
  border-radius: 30px;
  font-size: 16px;
  text-align: center;
  outline: none;
  transition: 0.3s ease;
}

.input-box:focus {
  border-color: #00bf63;
  box-shadow: 0 0 8px rgba(0, 191, 99, 0.3);
}

.submit-btn {
  background-color: #FFD700;
  color: #000;
  font-weight: bold;
  border: none;
  border-radius: 30px;
  padding: 12px 25px;
  cursor: pointer;
  transition: 0.3s ease;
}

.submit-btn:hover {
  background-color: #ffcc00;
}

.nav-link{
margin:0 15px; 
text-decoration:none;
 color:#333;
  font-weight:bold;
  transition: color 0.3s ease;
 
list-style: none;
display: flex;
gap:25px;
}

.nav-links li a {
  text-decoration: none;
  color: #333;
  font-weight: 500;
}

/* .menu-toggle,
.mobile-links {
  display: none;
}

@media (max-width: 768px) {
  .nav-links {
    display: none; /* hide desktop menu *
  }

  .menu-toggle {
    display: block;
    font-size: 22px;
    cursor: pointer;
  }

  .mobile-links {
    display: none;
    position: absolute;
    top: 70px;
    right: 20px;
    background: white;
    list-style: none;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  }

  .mobile-links li {
    margin: 10px 0;
  }

  .mobile-links li a {
    text-decoration: none;
    color: #333;
  }

  .mobile-links.show {
    display: block;
  }
} */


.nav-link:hover{
    color : blue ;
    text-decoration: none;
}


.sup{
    
      background-color: black; 
      color:white; 
      border-radius:50%; 
      padding:1px 5px; 
      font-size:10px; 
      position:absolute; 
      top:-8px; 
      right:-10px;
}

.productlist{
    color: #cdad7d; 
      width: 30%; 
      min-width: 150px;
      padding: 0.5em 1em; 
      border: 1px solid #cdad7d; 
      background-color:#fff0ce ; 
      text-align: center; 
      border-radius: 50px;
      box-sizing: border-box;
}

.buttonstyle{
    background-color: #FFD700; 
      text-align: center;
      border: none; 
      padding: 8px 15px; 
      border-radius: 30px; 
      font-weight: bold; 
      cursor: pointer;
      width: auto;
      height: auto;

}

.searchbox{

      flex: 1 1 300px;
      min-width: 200px;
      max-width: 600px;
      padding: 19px 20px;
      border: 1px solid #000;
      border-radius: 50px;
      text-align: center;
      background-color: #fff;
      font-size: 16px;
    margin-left: 30px;
}
.compare{
    flex: 0 1 200px;
      min-width: 150px;
      padding: 21px 20px;
      border: 1px solid #000;
      border-radius: 50px;
      background-color: #00bf63;
      color: #000;
      font-weight: bold;
      cursor: pointer;
      text-align: center;
      margin-left: 30px;
}

.itemstyle{
  background-color: #fffde7; 
  
  border: 2px solid #ddd;
   padding: 15px; 
  border-radius: 10px; 
  text-align: center;
}

.shopnowbutton{
  background-color: green;
   color: white; 
  padding: 15px 35px;
   border: none; 
   border-radius: 20px;
   cursor: pointer;
}

.emailstyle
{
   flex: 1 1 300px;
      min-width: 100px;
      max-width: 300px;
      padding: 15px 22px;
      border: 1px solid #000;
      border-radius: 50px;
      text-align: center;
      background-color: #fff;
      font-size: 16px;
    
}
.notifyme
{
  font-size: 20px;
      flex: 0 1 200px;
      min-width: 150px;
      padding: 11px 20px;
      border: 1px solid #000;
      border-radius: 50px;
      background-color: #ffd700;
      color: #000;
      font-weight: bold;
      cursor: pointer;
      text-align: center;
}
.iconstyle{

  text-decoration:none; 
  color:rgb(0, 0, 0);
   position:relative;
}

.features {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    padding: 30px;
    
}

.feature-box {
    flex: 1;
    padding: 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
    font-size: 16px;
    
}

/* MOBILE VERSION */
@media (max-width: 768px) {
    .features {
        flex-direction: column;
        padding: 20px;
    }

    .feature-box {
        margin-bottom: 20px;
    }
}

.gridinput{
  background-color: #fff0ce;
}
.gridp1{
   background-color: #fff0ce;
  text-align: left ; 
  font-size: 32px ;
   font-family:    Libre Baskervilla, open sans;
   font-weight: bold;
     padding-left: 4%;
}
 

.slider-container {
  overflow: hidden;
  width: 100%;
  position: relative;
}

.product-slider {
  display: flex;
  transition: transform .6s ease;
}

.product-card {
  box-sizing: border-box;
  padding: 10px;
  text-align: center;
}

 /* .carousel-inner > .item > img,
  .carousel-inner > .item > a > img {
    width: 70%;
    margin: auto;
  } */
 
.carousel-inner > .item > img {
  width: 400px;          /* full width of carousel */
  height: 300px;        /* fixed height */
  object-fit: cover;    /* crop large, zoom small images */
  display: block;
  margin: 0 auto; 
  background-color: white;     /* center horizontally */
}
@media (max-width: 768px) {
  .carousel-inner > .item > img {
    height: 200px;  /* smaller height on mobile */
  }
}

/* REMOVE LEFT & RIGHT GRADIENT BACKGROUND */
.carousel-control.left,
.carousel-control.right {
    background-image: none !important;
    background-color: transparent !important;
}

/* OPTIONAL: make arrows look cleaner */
/* .carousel-control .glyphicon-chevron-left,
.carousel-control .glyphicon-chevron-right {
    color: #000; /* change arrow color (optional) */
    /* font-size: 25px;
/* } */ 


/* Basic Navbar */
.footer {
  background-color: #000;
  color: white;
  padding: 30px;
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  font-family: Georgia, 'Times New Roman', Times, serif;
}

.footer-left {
  font-size: 24px;
  flex: 1;
  min-width: 250px;
}

.footer-right {
  font-size: 16px;
  text-align: right;
  flex: 1;
  min-width: 250px;
}

.footer-right p {
  margin: 5px 0;
}

.footer-bottom {
  width: 100%;
  text-align: center;
  margin-top: 20px;
  font-size: 14px;
}

/*image model responsive */
/* .scroll-container {
    width: 100%;
    overflow: hidden;        
}

.scroll-container img {
    width: 100%;          
    height: auto;
    animation: scroll 15s linear infinite;
}


@keyframes scroll {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%); 
        
    }
}


@media (max-width: 768px) {
    .scroll-container img {
        /* width: 200%; 
        animation-duration: 20s;
    }
} 
 */
 .scroll-container {
    width: 100%;
    overflow: hidden;
}

/* DESKTOP — no animation */
.scroll-container img {
    width: 100%;
    height: auto;
    transform: translateX(0); /* important */
}

/* MOBILE — enable scrolling */
@media (max-width: 768px) {
    .scroll-container img {
        animation: scroll 15s linear infinite;
        width: 200%;
    }

    @keyframes scroll {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-50%);
        }
    }
}

/* ===== WELCOME OVERLAY ===== */
/* ===== WELCOME OVERLAY ===== */
#welcomeOverlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.35);
    backdrop-filter: blur(6px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    animation: fadeIn 0.6s ease;
}

/* CARD */
.welcome-card {
    position: relative;
    /* background: linear-gradient(135deg, #FFD700, #fff0ce); */
    background: white;
    padding: 40px 30px;
    width: 90%;
    max-width: 420px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 25px 50px rgba(0,0,0,0.25);
    animation: scaleUp 0.6s ease;
}

/* HEADING */
.welcome-card h1 {
    font-size: 30px;
    color: #222;
    margin-bottom: 12px;
}

.welcome-card h1 span {
    color: #b89600;
}

/* TEXT */
.welcome-card p {
    font-size: 15px;
    color: #444;
    line-height: 1.6;
}

/* CLOSE BUTTON */
.close-btn {
    position: absolute;
    top: 12px;
    right: 14px;
    background: rgba(255,255,255,0.8);
    border: none;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    font-size: 22px;
    cursor: pointer;
    transition: 0.3s ease;
}

.close-btn:hover {
    background: #fff;
    transform: rotate(90deg);
}

/* ANIMATIONS */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes scaleUp {
    from {
        transform: scale(0.85);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

/* MOBILE */
@media (max-width: 480px) {
    .welcome-card h1 {
        font-size: 24px;
    }
}



.user-logged{
    background:#FFD700;
    color:#222;
    padding:8px 18px;
    border-radius:25px;
    font-weight:600;
    font-size:14px;
    cursor:default;
}

/* .get-started-btn{
    background:#FFD700;
    color:#222;
    padding:8px 18px;
    border-radius:25px;
    font-weight:600;
    text-decoration:none;
} */
/* ===== USER NAME + ICON WRAPPER (recommended) ===== */

/* NAV RIGHT CONTAINER */
.nav-right{
    display: flex;
    align-items: center;
    gap: 6px;              /* space between username & icon */
    position: relative;
}
.user-area {
    display: flex;
    align-items: center;
    gap: 6px;
}

/* ===== DROPDOWN ICON ===== */
.user-icon {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #FFD700;
    color: #222;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    transition: all 0.25s ease;
}

/* Hover effect */
.user-icon:hover {
    background: #e6c200;
    transform: rotate(180deg);
}

/* Active (when popup open – optional) */
.user-icon.active {
    transform: rotate(180deg);
}

/* Mobile touch friendly */
@media (max-width: 768px) {
    .user-icon {
        width: 30px;
        height: 30px;
        font-size: 16px;
    }
}


/* USER NAME BUTTON */
/* .user-name-btn {
    background: #FFD700;
    border-radius: 20px;
    padding: 8px 14px;
    font-weight: 600;
    border: none;
} */

.user-name-btn{
    padding: 10px 18px;
    border-radius: 30px;
    background: #FFD700;
    color: #222;
    font-weight: 600;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
}


/* ACCOUNT POPUP */
.account-popup {
    position: fixed;
    top: 80px;
    right: 20px;
    width: 260px;
    background: #fff;
    padding: 16px;
    border-radius: 12px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    display: none;
    z-index: 99999;
}

.account-popup h3 {
    margin-bottom: 10px;
}

.account-popup p {
    font-size: 14px;
    margin: 6px 0;
}

/* LOGOUT BUTTON */
.logout-btn {
    display: block;
    margin-top: 12px;
    padding: 10px;
    background: red;
    color: #fff;
    text-align: center;
    border-radius: 8px;
    text-decoration: none;
}

</style>


</head>


<body class="container" >
<!-- WELCOME OVERLAY -->

<!-- WELCOME OVERLAY -->
<div id="welcomeOverlay">
  <div class="welcome-card">
    <button class="close-btn" onclick="closeWelcome()">×</button>

    <h1> Welcome to <span style="font-weight: bold;">Prizo</span></h1>
    <p>
      Start shopping smartly 💛  
      Compare prices, track deals, and never overpay again.
    </p>
  </div>
</div>


         <header>
   <!-- <nav class="nav">
  <div class="logo">
    <img src="assets/images/logo-removebg-preview.png" alt="Logo">
  </div>

  <!-- Hamburger --
  <div class="menu-toggle" id="menuToggle">
    <i class="fa-solid fa-bars"></i>
  </div>

  <!-- Search --
  <div class="search-box">
    <form action="daraz.html">
      <input type="text" placeholder="Search">
      <button type="submit">&#128269;</button>
    </form>
  </div>

   Get Started --
  <div class="getget-started-btn" onclick="window.location.href='Loginn.php'">
    GET STARTED
  </div>

  <!-- Mobile Menu --
  <ul class="mobile-links" id="mobileMenu">
    <li><a href="#">Home</a></li>
    <li><a href="#">Categories</a></li>
    <li><a href="#">About Us</a></li>
  </ul>
</nav>  -->

<nav class="nav">
  <div class="logo">
    <img src="assets/images/logo-removebg-preview.png" alt="Logo">
  </div>

  <!-- Desktop Menu -->
  <!-- <ul class="links">
    <li><a href="#">Home</a></li>
    <li><a href="#">Categories</a></li>
    <li><a href="#">About Us</a></li>
  </ul> -->

 <!-- Mobile Menu -->
  <ul class="mobile-links" id="mobileMenu">
    <li><a href="#">Home</a></li>
    <li><a href="categories_page/categories.php">Categories</a></li>
    <li><a href="about_page/about.php">About Us</a></li>
  </ul>

  <!-- Search -->
  <div class="search-box">
    <form action="compare_page/daraz.html">
      <input type="text" placeholder="Search">
      <button type="submit">&#128269;</button>
    </form>
  </div>



<!-- <div class="user-dropdown">
    <button class="user-btn" id="userBtn" type="button">
        <span class="user-avatar">
            <?= strtoupper($_SESSION['name'][0]); ?>
        </span>
        <span class="user-name"><?= htmlspecialchars($_SESSION['name']); ?></span>
        <i class="arrow">▾</i>
    </button>

    <div class="dropdown-menu" id="dropdownMenu">
        <a href="login_system/account.php">My Account</a>
        <a href="login_system/logout.php" class="logout">Logout</a>
    </div>
</div> -->



<div class="nav-right">

<?php if (isset($_SESSION['name'])): ?>

    <!-- USER NAME BUTTON -->
    <button class="getget-started-btn user-name-btn">
        <?= htmlspecialchars($_SESSION['name']); ?>
    </button>

    <!-- USER ICON -->
    <!-- <div class="user-icon" onclick="toggleAccountPopup()">▾</div> -->

    <div class="user-area">
   
    <div class="user-icon" onclick="toggleAccountPopup()">▾</div>
</div>


<?php else: ?>

 <a href="login_system/loginn.php" class="getget-started-btn">
        Get Started
    </a>

    <!-- USER ICON -->
    <!-- <div class="user-icon" onclick="window.location.href='login_system/loginn.php'">▾</div> -->

<?php endif; ?>

</div>

 

  

  <!-- Get Started -->
  <!-- <div class="getget-started-btn" onclick="window.location.href='login_system/Loginn.php'">
    GET STARTED
  </div> -->

  <!-- Hamburger (mobile only) -->
  <div class="menu-toggle" id="menuToggle">
    <i class="fa-solid fa-bars"></i>
  </div>

 
</nav>

  <!-- Banner Video -->
  <video class="hero-video" autoplay muted loop>
    <source src="assets/vedios/website banner2.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</header>

         
<!--start seaction-->
        <div style="background-color: #fff0ce;">

          <main class="start-section">
            <p class="tagline">
              <span class="highlight">Stop Overpaying</span><br>
              <span >Find the lowest prices in seconds</span>
            </p>

            <br>
            <p class="howtostart">How to start ?</p>
          </main>

          <!-- 3 Videos Row -->
           <div class="video-slider-container">
  <div class="video-row" id="videoRow">
    <div class="video-card">
      <video autoplay muted loop class="tutorial-video">
        <source src="assets/vedios/searchproduct.mp4" type="video/mp4">
      </video>
      <span class="video-title">Search Your Product</span>
      <span class="video-subtitle">Type in search bar</span>
    </div>

    <div class="video-card">
      <video autoplay muted loop class="tutorial-video">
        <source src="assets/vedios/scrollig.mp4" type="video/mp4">
      </video>
      <span class="video-title">Compare Prices</span>
      <span class="video-subtitle">See Best Price in Seconds</span>
    </div>

    <div class="video-card">
      <video autoplay muted loop class="tutorial-video">
        <source src="assets/vedios/product done.mp4" type="video/mp4">
      </video>
      <span class="video-title">Get the Best Deal</span>
      <span class="video-subtitle">Click and Save Money</span>
    </div>
  </div>

  <!-- Dots for manual control -->
  <div class="slider-dots">
    <span class="dot video-dot" data-index="0"></span>
<span class="dot video-dot" data-index="1"></span>
<span class="dot video-dot" data-index="2"></span>

  </div>
</div>


</div>


          <br><br><br><br>
        

        <div style="padding: 4%;">
          <p class="section-heading">
            <span  class="bold-line">Your Smart Shopping Journey</span><br><br>
            <span>Started Here</span>
          </p>

         <form action="compare_page/daraz.html" method="post" style=" display:  flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  width: 100%;
  padding: 10px;">
  
  <input 
    type="text"
    list="products"
    class="searchbox"
    placeholder="Enter your Product e.g. Nike Shoes...">

  
      

  <!-- Datalist options -->
  <datalist id="products">
    <option value="Nike Shoes">
    <option value="Smart Watch">
    <option value="Headphones">
    <option value="Laptop">
    <option value="T-Shirt">
    <option value="Perfume">
  </datalist>
  <input 
    type="submit" 
    class="compare"
    name="compare" 
    value="Compare Now" >
    
</form>

        </div>

 
   
    
<div class="container">
  <br>
  <div id="myCarousel" class="carousel slide" data-ride="carousel">
    <!-- Indicators -->
    <ol class="carousel-indicators">
      <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
      <li data-target="#myCarousel" data-slide-to="1"></li>
      <li data-target="#myCarousel" data-slide-to="2"></li>
      <li data-target="#myCarousel" data-slide-to="3"></li>
    </ol>

    <!-- Wrapper for slides -->
    <div class="carousel-inner" role="listbox" >

      <div class="item active" >
        <img src="assets/images/723d99fdcc292229155d456a7454318b.jpg" alt="Chania" width="460" height="345">
        <div class="carousel-caption">
          <h3>CloudStep Casual</h3>
          <p >Everyday casual shoes designed for comfort</p>
        </div>
      </div>

      <div class="item">
        <img src="assets/images/9a2ba918481e8168ef5c7280d0aee04c-1-1_4859858b-1f11-48ca-b0c8-fe09b1066a77.jpg" alt="Chania" width="460" height="345">
        <div class="carousel-caption">
          <h3>RoyalLeather Classic</h3>
          <p>Genuine leather boots polished with a classic finish</p>
        </div>
      </div>
    
      <div class="item">
        <img src="assets/images/9fea9ee9ebe54613ad729d958a9a735f.jpg" alt="Flower" width="460" height="345">
        <div class="carousel-caption">
          <h3>Femina Style</h3>
          <p>Soft cushioned flat shoes for daily wear</p>
        </div>
      </div>

      <div class="item">
        <img src="assets/images/Untitleddesign_png_83dc5c2e-5293-46e8-a813-ff5c81db804f_533x.jpg" alt="Flower" width="460" height="345">
        <div class="carousel-caption">
          <h3>AquaStep Footwear</h3>
          <p>Waterproof rubber shoes ideal for rainy seasons</p>
        </div>
      </div>
  
    </div>

    <!-- Left and right controls -->
    <a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>
</div>


<br><br><br><br>
<div class="gridinput">
  <br>
<p class="gridp1">Price to high?</p>
<p style="text-align: center; font-style: italic; font-family: sans-serif; font-size: 20px ;">Enter you email /WhatsApp & we’ll notify you when the price goes down</p><br>


<form class="contact-form"
      action="<?= isset($_SESSION['email']) ? 'notify_success.php' : 'javascript:void(0)' ?>"
      method="POST"
      autocomplete="on"
      onsubmit="return checkLoginBeforeNotify();">

    <!-- EMAIL -->
    <input
        type="email"
        name="email"
        class="input-box"
        placeholder="Enter your email"
        autocomplete="email"
        value="<?= isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : '' ?>"
        <?= isset($_SESSION['email']) ? 'readonly' : '' ?>
        required
    >

    <!-- PHONE -->
    <input
        type="tel"
        name="phone"
        class="input-box"
        placeholder="Enter your contact number"
        autocomplete="tel"
        required
    >

    <!-- USERNAME (hidden, only if logged in) -->
    <?php if (isset($_SESSION['name'])): ?>
        <input type="hidden" name="username" value="<?= htmlspecialchars($_SESSION['name']); ?>">
    <?php endif; ?>

    <button type="submit" class="submit-btn">Notify Me</button>
</form>


    <br>
    </div>
<br>
<br>
<br>
<br>
<br>
<!-- <img src="Copy of Find the lowest prices in second.png" width="100%" alt="Model" > -->
<!-- <img src="Copy of Find the lowest prices in second.png" class="responsive-banner" alt="Model"> -->


<div class="scroll-container">
    <img src="assets/images/Copy of Find the lowest prices in second.png" alt="banner">
</div>

<br>


<?php if (isset($_GET['logout'])): ?>
<div style="
    background:#e8fff0;
    color:#0a7a3d;
    padding:12px;
    text-align:center;
    font-weight:600;
">
    ✅ Your account has been successfully logged out
</div>
<?php endif; ?>


<?php if (isset($_SESSION['name'])): ?>
<div id="accountPopup" class="account-popup">

    <h3>My Account</h3>

    <p><b>Name:</b> <?= htmlspecialchars($_SESSION['name']); ?></p>
    <p><b>Email:</b> <?= htmlspecialchars($_SESSION['email']); ?></p>

    <a href="/website/login_system/logout.php" class="logout-btn">
        Logout
    </a>

</div>
<?php endif; ?>



<div class="features">
  <div class="feature-box">
    🤝<br>
    <span><b>Trusted Sources</b></span><br>
    We show prices from trusted and verified sources only.
    This ensures you get accurate price information and real products.
  </div>

  <div class="feature-box">
    🔒<br>
    <span><b>Secure System</b></span><br>
    We show prices from trusted and verified sources only.
    This ensures you get accurate price information and real products.
  </div>
</div>

<a href="compare_page/daraz.html" >
<img src="assets/images/Copy of Copy of Find the lowest prices in second.png" usemap="#shopmap" alt="Shop Banner" width="100%" />

<map name="shopmap">
  <!-- Only the 'Shop Now' button area clickable -->
  <area shape="rect" coords="580,468,773,556" href="shop.html" alt="Shop Now">
</map>
</a>
</section>
<!-- </div> -->

  <footer class="footer">
  <div class="footer-left">
    Contact us for <br>
    inquiries and partnerships.
  </div>

  <div class="footer-right">
    <p><b>Address</b><br>
    123 Anywhere St., Any City ST 12345<br>
    (123) 456-7890</p>

    <p><b>Email</b><br>
    hello@reallygreatsite.com</p>

    <p><b>Phone</b><br>
    +971-7298249</p>
  </div>

  <p class="footer-bottom">© 2025 My Website | All Rights Reserved</p>
</footer>

  <script>
// ✅ JavaScript for responsive navigation toggle
// const menuToggle = document.querySelector('.menu-toggle');
// const links = document.querySelector('.links');

// menuToggle.addEventListener('click', () => {
//   links.classList.toggle('active');
// });


 
  const menuToggle = document.getElementById("menuToggle");
  const mobileMenu = document.getElementById("mobileMenu");

  menuToggle.addEventListener("click", () => {
    mobileMenu.style.display =
      mobileMenu.style.display === "block" ? "none" : "block";
  });



// ---------------------------------------
// 🎬 VIDEO SLIDER (Auto-scroll + swipe)
// ---------------------------------------
document.addEventListener("DOMContentLoaded", function() {

  const row = document.getElementById("videoRow");
  const dots = document.querySelectorAll(".video-dot"); // 👈 USE UNIQUE CLASS!
  let currentIndex = 0;
  let startX = 0;
  let endX = 0;
  let autoSlideInterval;

  if (!row || dots.length === 0) return; // if elements not found, stop script

  function showSlide(index) {
    currentIndex = (index + dots.length) % dots.length;
    row.style.transform = `translateX(-${currentIndex * 100}%)`;

    dots.forEach(dot => dot.classList.remove("active"));
    dots[currentIndex].classList.add("active");
  }

  function startAutoSlide() {
    stopAutoSlide();
    autoSlideInterval = setInterval(() => {
      showSlide(currentIndex + 1);
    }, 4000);
  }

  function stopAutoSlide() {
    clearInterval(autoSlideInterval);
  }

  dots.forEach(dot => {
    dot.addEventListener("click", () => {
      stopAutoSlide();
      showSlide(parseInt(dot.dataset.index));
      startAutoSlide();
    });
  });

  row.addEventListener("touchstart", (e) => {
    startX = e.touches[0].clientX;
  });

  row.addEventListener("touchend", (e) => {
    endX = e.changedTouches[0].clientX;
    if (startX - endX > 50) {
      stopAutoSlide();
      showSlide(currentIndex + 1);
      startAutoSlide();
    } else if (endX - startX > 50) {
      stopAutoSlide();
      showSlide(currentIndex - 1);
      startAutoSlide();
    }
  });

  // ▶ Start automatic slide
  startAutoSlide();
});

$(document).ready(function(){
  // Activate Carousel
  $("#myCarousel").carousel();
    
  // Enable Carousel Indicators
  $(".item1").click(function(){
    $("#myCarousel").carousel(0);
  });
  $(".item2").click(function(){
    $("#myCarousel").carousel(1);
  });
  $(".item3").click(function(){
    $("#myCarousel").carousel(2);
  });
  $(".item4").click(function(){
    $("#myCarousel").carousel(3);
  });
    
  // Enable Carousel Controls
  $(".left").click(function(){
    $("#myCarousel").carousel("prev");
  });
  $(".right").click(function(){
    $("#myCarousel").carousel("next");
  });
});
// nav bar into side 
$(document).ready(function(){
  $('.menu-toggle').click(function(){
    $('.links').toggleClass('active');
  });
});



// const menuToggle = document.querySelector('.menu-toggle');
// const links = document.querySelector('.links');
// const searchBox = document.querySelector('.search-box');
// const getStarted = document.querySelector('.getget-started-btn');

// menuToggle.addEventListener('click', () => {
//   // Toggle the mobile menu
//   links.classList.toggle('active');

//   // Move search box and button into menu on mobile
//   if (window.innerWidth <= 768) 
//     links.appendChild(searchBox);
//     links.appendChild(getStarted);
//   }
// });


const searchInput = document.getElementById('search');
const suggestionBox = document.getElementById('suggestions');

searchInput.addEventListener('input', function() {
    let query = this.value;
    if(query.length < 1){
        suggestionBox.innerHTML = '';
        suggestionBox.style.display = 'none';
        return;
    }

    fetch('suggest.php?term=' + encodeURIComponent(query))
    .then(response => response.json())
    .then(data => {
        let html = '';
        data.forEach(item => {
            html += `<div class="suggest-item" style="padding:5px; cursor:pointer;">${item}</div>`;
        });
        suggestionBox.innerHTML = html;
        suggestionBox.style.display = 'block';

        document.querySelectorAll('.suggest-item').forEach(item => {
            item.addEventListener('click', function() {
                searchInput.value = this.innerText;
                suggestionBox.innerHTML = '';
                suggestionBox.style.display = 'none';
            });
        });
    });
});

// Hide suggestion box if clicked outside
document.addEventListener('click', function(e){
    if(!searchInput.contains(e.target) && !suggestionBox.contains(e.target)){
        suggestionBox.style.display = 'none';
    }
});


// document.getElementById("menuToggle").addEventListener("click", function () {
//   document.getElementById("mobileMenu").classList.toggle("show");
// });










document.addEventListener("DOMContentLoaded", function () {
    const overlay = document.getElementById("welcomeOverlay");

    // If already shown in this session → hide it
    if (sessionStorage.getItem("welcomeShown")) {
        overlay.style.display = "none";
    } else {
        overlay.style.display = "flex"; // show first time
        sessionStorage.setItem("welcomeShown", "true");

        // auto close after 4 seconds
        setTimeout(closeWelcome, 4000);
    }
});

function closeWelcome() {
    const overlay = document.getElementById("welcomeOverlay");
    if (!overlay) return;

    overlay.style.opacity = "0";
    setTimeout(() => {
        overlay.style.display = "none";
    }, 400);
}







function toggleAccountPopup() {
    const popup = document.getElementById("accountPopup");
    popup.style.display = popup.style.display === "block" ? "none" : "block";
}

// Close popup when clicking outside
document.addEventListener("click", function(e) {
    const popup = document.getElementById("accountPopup");
    const icon = document.querySelector(".user-icon");
    if (!popup || !icon) return;

    if (!popup.contains(e.target) && !icon.contains(e.target)) {
        popup.style.display = "none";
    }
});

function toggleAccountPopup() {
    document.querySelector('.user-icon').classList.toggle('active');
    document.querySelector('.account-popup').classList.toggle('show');
}


function checkLoginBeforeNotify() {
    const isLoggedIn = <?= isset($_SESSION['email']) ? 'true' : 'false' ?>;

    if (!isLoggedIn) {
        alert("🔒 Please login first to use this feature");
        window.location.href = "login_system/loginn.php";
        return false;
    }
    return true;
}





  </script>
    
  
</body>

</html>
