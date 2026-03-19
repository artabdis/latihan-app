<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Biodata</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6fb;
    color:#000;
    font-family: 'Segoe UI', sans-serif;

    display:flex;
    flex-direction:column;
    min-height:100vh;
}


body.dark-mode{
    background:#0b1f3a;
    color:#fff;
}


.navbar{
    background-color:#0a1f44;
}


.card{
    border:none;
    border-radius:12px;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
}

body.dark-mode .card{
    background:#13294b;
    color:#fff;
}


.profile-img{
    width:130px;
    height:130px;
    object-fit:cover;
    border-radius:50%;
    border:4px solid #0a1f44;
}


.progress-bar{
    background-color:#0a1f44;
    font-size:12px;
    font-weight:600;
}


.section-title{
    font-weight:600;
    color:#0a1f44;
}

body.dark-mode .section-title{
    color:#fff;
}


.card:hover{
    transform:translateY(-3px);
    transition:0.3s;
}


.main-content{
    flex:1;
}


footer{
    padding:15px;
    text-align:center;
    font-size:14px;
    color:#666;
    width:100%;
}

body.dark-mode footer{
    color:#ccc;
}

</style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark">
<div class="container">

<span class="navbar-brand mb-0 h1">My Dashboard</span>

<div>
<button onclick="toggleMode()" class="btn btn-light btn-sm me-2">
🌙 / ☀️
</button>

<a href="/logout" class="btn btn-light btn-sm">Logout</a>
</div>

</div>
</nav>


<div class="container mt-4 main-content">
<div class="row">

<!-- PROFILE -->
<div class="col-md-4 mb-4">
<div class="card text-center p-4">

<img src="/img/p1.jpeg" class="profile-img">

<h4 class="mt-2">Abdis Shahid Al Amin</h4>
<p class="text-muted">Mahasiswa / Programmer</p>

<hr>

<p>
📍 Indonesia <br>
📧 stiabdisbelajar@gmail.com
</p>

</div>
</div>


<!-- BIODATA -->
<div class="col-md-8">

<div class="card p-4 mb-4">
<h5 class="section-title mb-3">Biodata</h5>

<div class="row">

<div class="col-md-6">
<p><b>Nama :</b> Abdis Shahid Al Amin</p>
<p><b>Tanggal Lahir :</b> 20-12-2005</p>
<p><b>Umur :</b> 20 Tahun</p>
</div>

<div class="col-md-6">
<p><b>Status :</b> Mahasiswa</p>
<p><b>Universitas :</b> Institut Teknologi dan Sains Mandala</p>
<p><b>Jurusan :</b> Sistem Informasi</p>
</div>

</div>
</div>


<!-- ABOUT -->
<div class="card p-4 mb-4">
<h5 class="section-title mb-3">Tentang Saya</h5>

<p>
Saya adalah mahasiswa yang memiliki minat dalam bidang teknologi,
data analysis, dan pengembangan aplikasi. Saat ini saya sedang
mempelajari Laravel, PostgreSQL, dan pengolahan data.
</p>
</div>


<!-- SKILL -->
<p>HTML / CSS</p>
<div class="progress mb-3">
    <div class="progress-bar d-flex align-items-center justify-content-center" style="width:50%">
        50%
    </div>
</div>

<p>Laravel</p>
<div class="progress mb-3">
    <div class="progress-bar d-flex align-items-center justify-content-center" style="width:20%">
        20%
    </div>
</div>

<p>Python</p>
<div class="progress mb-3">
    <div class="progress-bar d-flex align-items-center justify-content-center" style="width:5%">
        5%
    </div>
</div>

<p>Data Analysis</p>
<div class="progress">
    <div class="progress-bar d-flex align-items-center justify-content-center" style="width:50%">
        50%
    </div>
</div>


<!-- FOOTER -->
<footer>
© 2026 Abdis Shahid Al Amin. All Rights Reserved.
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

/* DARK MODE + SIMPAN KE LOCAL STORAGE */
function toggleMode(){
    document.body.classList.toggle("dark-mode");

    if(document.body.classList.contains("dark-mode")){
        localStorage.setItem("mode","dark");
    } else {
        localStorage.setItem("mode","light");
    }
}

/* LOAD MODE SAAT HALAMAN DIBUKA */
window.onload = function(){

    if(localStorage.getItem("mode") === "dark"){
        document.body.classList.add("dark-mode");
    }

    /* animasi progress */
    let bars = document.querySelectorAll('.progress-bar');

    bars.forEach(function(bar){
        let width = bar.style.width;
        bar.style.width = "0";

        setTimeout(function(){
            bar.style.width = width;
            bar.style.transition = "1.5s";
        },200);
    });

}

</script>

</body>
</html>