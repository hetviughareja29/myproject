<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us | VivahVogue</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Segoe UI', sans-serif;
}

body{
  background:#111;
  color:#fff;
  line-height:1.7;
}

/* NAVBAR */
.navbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:20px 60px;
  background:#000;
}

.logo-area{
  display:flex;
  align-items:center;
  gap:10px;
}

.logo-area img{
  width:36px;
  height:36px;
  border-radius:50%;
}

.logo-text{
  font-size:24px;
  font-weight:bold;
}

.menu a{
  color:#fff;
  text-decoration:none;
  margin-left:25px;
  font-size:14px;
}

.menu a:hover{
  color:#d4af37;
}

/* HERO */
.about-hero{
  height:60vh;
  background:url('https://images.pexels.com/photos/948185/pexels-photo-948185.jpeg')
             center/cover no-repeat;
  display:flex;
  align-items:center;
  justify-content:center;
  position:relative;
}

.about-hero::after{
  content:"";
  position:absolute;
  inset:0;
  background:rgba(0,0,0,0.55);
}

.about-hero h1{
  position:relative;
  font-size:54px;
  z-index:1;
  animation:slideUp 1.2s ease;
}

/* SECTION */
.section{
  padding:80px 80px;
  background:#111;
}

.section.light{
  background:#fff;
  color:#111;
}

.section h2{
  font-size:36px;
  margin-bottom:20px;
}

.section p{
  font-size:18px;
  color:#ccc;
}

.section.light p{
  color:#444;
}

/* GRID */
.about-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:60px;
  align-items:center;
}

.about-grid img{
  width:100%;
  border-radius:16px;
}

/* STATS */
.stats{
  display:grid;
  grid-template-columns:repeat(4,1fr);
  gap:30px;
  text-align:center;
}

.stat-box{
  background:#000;
  padding:40px 20px;
  border-radius:16px;
}

.stat-box h3{
  font-size:36px;
  color:#d4af37;
}

.stat-box p{
  font-size:14px;
  color:#aaa;
}

/* WHY US */
.why-us{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:30px;
}

.why-card{
  background:#000;
  padding:30px;
  border-radius:18px;
  transition:.4s;
}

.why-card:hover{
  transform:translateY(-10px);
  box-shadow:0 20px 40px rgba(212,175,55,.3);
}

.why-card h4{
  color:#d4af37;
  margin-bottom:10px;
}

/* FOOTER */
.footer{
  background:#000;
  text-align:center;
  padding:20px;
  font-size:14px;
  color:#aaa;
}

/* ANIMATION */
@keyframes slideUp{
  from{opacity:0; transform:translateY(80px);}
  to{opacity:1; transform:translateY(0);}
}

/* RESPONSIVE */
@media(max-width:900px){
  .about-grid{
    grid-template-columns:1fr;
  }
  .stats{
    grid-template-columns:1fr 1fr;
  }
  .why-us{
    grid-template-columns:1fr;
  }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
  <div class="logo-area">
    <img src="https://cdn-icons-png.flaticon.com/512/3176/3176290.png">
    <div class="logo-text">VivahVogue</div>
  </div>
  <div class="menu">
    <a href="index.html">Home</a>
    <a href="about.html">About</a>
    <a href="#">Collection</a>
    <a href="#">Gallery</a>
    <a href="#">Contact</a>
  </div>
</div>

<!-- HERO -->
<section class="about-hero">
  <h1>About VivahVogue</h1>
</section>

<!-- WHO WE ARE -->
<section class="section">
  <div class="about-grid">
    <div>
      <h2>Who We Are</h2>
      <p>
        VivahVogue is a premium wedding wear rental platform designed to make
        luxury bridal and groom outfits accessible and affordable. We believe
        that every wedding deserves elegance, royalty, and perfection without
        unnecessary expense.
      </p>
      <p>
        Our collection includes designer lehengas, gowns, cholis, sherwanis,
        and complete wedding attire curated for modern Indian weddings.
      </p>
    </div>

    <img src="https://images.pexels.com/photos/1704488/pexels-photo-1704488.jpeg">
  </div>
</section>

<!-- STATS -->
<section class="section light">
  <div class="stats">
    <div class="stat-box">
      <h3>500+</h3>
      <p>Designer Outfits</p>
    </div>
    <div class="stat-box">
      <h3>300+</h3>
      <p>Happy Brides & Grooms</p>
    </div>
    <div class="stat-box">
      <h3>50+</h3>
      <p>Wedding Stylists</p>
    </div>
    <div class="stat-box">
      <h3>10+</h3>
      <p>Cities Covered</p>
    </div>
  </div>
</section>

<!-- WHY CHOOSE US -->
<section class="section">
  <h2 style="text-align:center;margin-bottom:40px;">Why Choose VivahVogue</h2>

  <div class="why-us">
    <div class="why-card">
      <h4>Luxury on Rent</h4>
      <p>Wear premium designer outfits without the burden of buying.</p>
    </div>

    <div class="why-card">
      <h4>Perfect Fit</h4>
      <p>Professionally fitted outfits for comfort and elegance.</p>
    </div>

    <div class="why-card">
      <h4>Affordable & Sustainable</h4>
      <p>Save money and support sustainable fashion choices.</p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<div class="footer">
  © 2026 VivahVogue | Wedding Wear On Rent
</div>

</body>
</html>
