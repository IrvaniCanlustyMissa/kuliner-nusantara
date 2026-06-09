<!DOCTYPE html>
<html>
<head>

<title>Info Kuliner Nusantara</title>

<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<style>

body{
    font-family: Georgia, serif;
    background:#faf7f2;
}


.navbar{
    background:white;
    padding:20px;
}


.logo{
    font-size:26px;
    font-weight:bold;
    color:#8b4513;
}


.hero{
    height:450px;
    background:
    linear-gradient(
        rgba(0,0,0,.4),
        rgba(0,0,0,.4)
    ),
    url('https://images.unsplash.com/photo-1504674900247-0877df9cc836');

    background-size:cover;
    background-position:center;

    color:white;

    display:flex;
    align-items:center;
    justify-content:center;

    text-align:center;
}


.hero h1{
    font-size:55px;
}


.section-title{
    text-align:center;
    margin:60px 0 30px;
    color:#8b4513;
}


.card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px #ddd;
}


.card img{
    object-fit:cover;
}


.btn-custom{
    background:#8b4513;
    color:white;
}


.btn-custom:hover{
    background:#6d350d;
    color:white;
}


</style>


</head>



<body>


<!-- NAVBAR -->

<div class="navbar">

<div class="container d-flex justify-content-between">


<div class="logo">
Kuliner Nusantara
</div>


<a href="/admin" 
class="btn btn-outline-dark">

Admin

</a>


</div>

</div>





<!-- HERO -->

<section class="hero">

<div>

<h1>
Rasa Nusantara
</h1>

<p>
Temukan informasi kuliner khas Indonesia
</p>

</div>


</section>





<div class="container">


<h2 class="section-title">
Rekomendasi Kuliner
</h2>



<form method="GET" class="mb-5">


<input
type="text"
name="search"
placeholder="Cari kuliner favorit..."
class="form-control form-control-lg">


</form>





<div class="row">



@foreach($kuliners as $item)



<div class="col-md-4 mb-4">


<div class="card">


<img
src="{{ asset('storage/'.$item->gambar) }}"
height="250">


<div class="card-body">


<h4>
{{ $item->judul }}
</h4>



<p>

{{ Str::limit($item->deskripsi,100) }}

</p>



<small>

Oleh {{ $item->author }}

<br>

{{ $item->tanggal }}

</small>



<br><br>



<a
href="/detail/{{ $item->id }}"
class="btn btn-custom">

Lihat Detail

</a>



</div>


</div>


</div>



@endforeach



</div>


</div>



</body>
</html>