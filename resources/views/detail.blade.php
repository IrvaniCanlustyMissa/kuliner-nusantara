<!DOCTYPE html>
<html>

<head>

<title>
{{ $kuliner->judul }}
</title>


<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<style>

body{

    background:#faf7f2;
    font-family:Georgia, serif;

}



/* NAVBAR */

.navbar{

    background:white;
    padding:20px;

    box-shadow:
    0 3px 15px rgba(0,0,0,.08);

}


.logo{

    font-size:26px;
    font-weight:bold;
    color:#8b4513;

}





/* HEADER */

.hero-detail{

    background:#8b4513;

    padding:80px 20px;

    color:white;

    text-align:center;

}


.hero-detail h1{

    font-size:55px;
    font-weight:bold;

}


.hero-detail p{

    font-size:18px;

}





/* CONTENT */


.content-box{

    background:white;

    margin-top:-40px;

    position:relative;

    padding:40px;

    border-radius:20px;


    box-shadow:
    0 10px 30px rgba(0,0,0,.12);

}



.food-image{


    width:100%;

    max-height:500px;

    object-fit:cover;

    border-radius:20px;

    margin-bottom:30px;

}



.info{

    color:#777;

    font-size:15px;

}



.description{

    font-size:18px;

    line-height:1.8;

    text-align:justify;

}




.btn-custom{

    background:#8b4513;

    color:white;

    padding:

    10px 25px;

}



.btn-custom:hover{


    background:#663300;

    color:white;


}


</style>


</head>





<body>




<!-- NAVBAR -->


<div class="navbar">


<div class="container">


<div class="logo">


Kuliner Nusantara


</div>


</div>


</div>







<!-- JUDUL -->


<section class="hero-detail">


<h1>


{{ $kuliner->judul }}


</h1>



<p>


Cita rasa khas kuliner Indonesia


</p>



</section>








<!-- ISI DETAIL -->


<div class="container">



<div class="content-box">




<img

src="{{ asset('storage/'.$kuliner->gambar) }}"

class="food-image">





<p class="info">


Ditulis oleh 


<b>

{{ $kuliner->author }}

</b>



&nbsp; | &nbsp;



{{ $kuliner->tanggal }}



</p>




<hr>





<p class="description">


{{ $kuliner->deskripsi }}


</p>






<br>





<a 

href="/"

class="btn btn-custom">


← Kembali


</a>





</div>



</div>





<br><br>




</body>


</html>