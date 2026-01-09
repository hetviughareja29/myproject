<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>VivahVogue | Wedding Wear On Rent</title>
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
}

/* NAVBAR */
.navbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:20px 60px;
  position:absolute;
  width:100%;
}

.logo-area{
  display:flex;
  align-items:center;
  gap:10px;
}

.logo-area img{
  width:35px;
  height:35px;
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
.hero{
  height:100vh;
  display:flex;
  align-items:center;
  padding:0 60px;
}

.hero-text{
  width:50%;
}

.caption{
  font-size:52px;
  line-height:1.2;
  margin-bottom:20px;
  animation:slideUp 1.2s ease;
}

.hero-text p{
  font-size:18px;
  color:#ccc;
  margin-bottom:30px;
}

.hero-text button{
  padding:12px 30px;
  background:#d4af37;
  border:none;
  font-weight:bold;
  cursor:pointer;
}

/* RIGHT IMAGE */
.hero-image{
  width:520px;
  height:520px;
  margin-left:auto;
  border-radius:10px;
  overflow:hidden;
}

.hero-image img{
  width:100%;
  height:100%;
  object-fit:cover;
}

/* 🔲 GALLERY SECTION */
.gallery{
  background:#fff;
  padding:80px 60px;
  display:grid;
  grid-template-columns:repeat(4, 1fr); /* 4 images per row */
  gap:25px;
}

/* 🔲 SQUARE CARD */
.card{
  position:relative;
  aspect-ratio:1 / 1;   /* PERFECT SQUARE */
  overflow:hidden;
  border-radius:18px;
  cursor:pointer;
  background:#000;
  transition:transform 0.5s ease, box-shadow 0.5s ease;
}

.card img{
  width:100%;
  height:100%;
  object-fit:cover;
  transition:transform 0.9s cubic-bezier(0.19, 1, 0.22, 1);
}

/* GOLD OVERLAY */
.card::after{
  content:"";
  position:absolute;
  inset:0;
  background:linear-gradient(
    to top,
    rgba(0,0,0,0.55),
    rgba(0,0,0,0.2),
    transparent
  );
  opacity:0;
  transition:0.6s ease;
}

/* PREMIUM HOVER */
.card:hover{
  transform:translateY(-12px);
  box-shadow:0 30px 70px rgba(212,175,55,0.45);
}

.card:hover img{
  transform:scale(1.25);
}

.card:hover::after{
  opacity:1;
}

/* ANIMATION */
@keyframes slideUp{
  from{
    opacity:0;
    transform:translateY(80px);
  }
  to{
    opacity:1;
    transform:translateY(0);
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
    <a href="#">Home</a>
    <a href="#">About</a>
    <a href="#">Collection</a>
    <a href="#">Gallery</a>
    <a href="#">Contact</a>
  </div>
</div>

<!-- HERO -->
<section class="hero">
  <div class="hero-text">
    <h1 id="caption" class="caption">Where Every Wedding Begins in Style</h1>
    <p>Bridal Lehengas • Designer Gowns • Groom Sherwanis On Rent</p>
    <button>Explore Collection</button>
  </div>

  <div class="hero-image">
    <img src="https://images.pexels.com/photos/291759/pexels-photo-291759.jpeg">
  </div>
</section>

<!-- 🔲 GALLERY (8 IMAGES) -->
<section class="gallery">
  <div class="card"><img src="https://images.pexels.com/photos/1704488/pexels-photo-1704488.jpeg"></div>
  <div class="card"><img src="https://images.pexels.com/photos/291759/pexels-photo-291759.jpeg"></div>
  <div class="card"><img src="https://images.pexels.com/photos/2983464/pexels-photo-2983464.jpeg"></div>
  <div class="card"><img src="https://images.pexels.com/photos/1488463/pexels-photo-1488463.jpeg"></div>

  <div class="card"><img src="https://images.pexels.com/photos/2060248/pexels-photo-2060248.jpeg"></div>
  <div class="card"><img src="https://images.pexels.com/photos/3014853/pexels-photo-3014853.jpeg"></div>
  <div class="card"><img src="https://images.pexels.com/photos/2773190/pexels-photo-2773190.jpeg"></div>
  <div class="card"><img src="https://images.pexels.com/photos/291738/pexels-photo-291738.jpeg"></div>
</section>

<!-- CAPTION ROTATE -->
<script>
const captions = [
  "Where Every Wedding Begins in Style",
  "Redefining Wedding Elegance on Rent",
  "Dress Royal. Celebrate Grand."
];

let i=0;
const caption=document.getElementById("caption");

setInterval(()=>{
  i=(i+1)%captions.length;
  caption.style.animation="none";
  void caption.offsetWidth;
  caption.style.animation="slideUp 1.2s ease";
  caption.innerText=captions[i];
},3000);
</script>

</body>
</html>
