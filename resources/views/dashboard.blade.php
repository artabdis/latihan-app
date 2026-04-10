<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body{
    font-family: 'Poppins', sans-serif;
    background:#f4f6fb;
    display:flex;
}

/* SIDEBAR */
.sidebar{
    width:250px;
    height:100vh;
    background:#0a1f44;
    color:#fff;
    padding:20px;
    position:fixed;
}

.sidebar h4{
    font-weight:600;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:#cbd5e1;
    text-decoration:none;
    padding:10px;
    border-radius:8px;
    margin-bottom:10px;
}

.sidebar a:hover{
    background:#1e3a8a;
    color:#fff;
}

/* MAIN */
.main{
    margin-left:250px;
    padding:30px;
    width:100%;
}

.navbar{
    background:#fff;
    border-radius:12px;
    padding:15px 20px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
    margin-bottom:20px;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
}

.profile-img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    display:block;
    margin:auto;
    border:4px solid #0a1f44;
}

.progress-bar{
    font-size:12px;
    font-weight:500;
}

/* DARK MODE */
body.dark{
    background:#0b1f3a;
}

body.dark .navbar,
body.dark .card{
    background:#13294b;
    color:#fff;
}

body.dark .sidebar{
    background:#08162b;
}

</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>My App</h4>

    <a href="#"> Dashboard</a>
    <a href="#"> Profile</a>
    <a href="#"> Analytics</a>
    <a href="#"> Settings</a>

    <hr>

    <a href="/logout"> Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <!-- TOP NAV -->
    <div class="navbar d-flex justify-content-between">
        <h5 class="mb-0">Dashboard</h5>

        <button onclick="toggleMode()" class="btn btn-sm btn-dark">
            🌙 / ☀️
        </button>
    </div>

    <div class="row">

        <!-- PROFILE CARD -->
        <div class="col-md-4 mb-4">
            <div class="card p-4 text-center">
                <img src="/img/nick.jpg" class="profile-img mb-3">
                <h5>Abdis Shahid</h5>
                <p class="text-muted">Programmer</p>
            </div>
        </div>

        <!-- BIODATA -->
        <div class="col-md-8">
            <div class="card p-4 mb-4">
                <h5>Biodata</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p><b>Nama:</b> Abdis Shahid</p>
                        <p><b>Status:</b> Mahasiswa</p>
                    </div>
                    <div class="col-md-6">
                        <p><b>Jurusan:</b> Sistem Informasi</p>
                        <p><b>Minat:</b> Data Analyst</p>
                    </div>
                </div>
            </div>

            <!-- SKILLS -->
            <div class="card p-4">
                <h5>Skills</h5>

                <p>HTML</p>
                <div class="progress mb-3">
                    <div class="progress-bar" style="width:60%">60%</div>
                </div>

                <p>Laravel</p>
                <div class="progress mb-3">
                    <div class="progress-bar" style="width:30%">30%</div>
                </div>

                <p>Python</p>
                <div class="progress">
                    <div class="progress-bar" style="width:20%">20%</div>
                </div>
            </div>

        </div>

    </div>

</div>

<script>
function toggleMode(){
    document.body.classList.toggle('dark');
    localStorage.setItem('mode', document.body.classList.contains('dark') ? 'dark' : 'light');
}

window.onload = function(){
    if(localStorage.getItem('mode') === 'dark'){
        document.body.classList.add('dark');
    }
}
</script>

</body>
</html>
