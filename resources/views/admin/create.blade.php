<!DOCTYPE html>
<html>

<head>

<title>Tambah Kuliner</title>


<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<style>

body{
    background:#faf7f2;
    font-family:Georgia, serif;
}


.header{

    background:#8b4513;
    padding:35px;
    color:white;

}



.form-box{

    background:white;

    margin-top:40px;

    padding:40px;

    border-radius:25px;

    box-shadow:
    0 10px 30px rgba(0,0,0,.1);

}



label{

    font-weight:bold;

    color:#5c3210;

}



.btn-brown{

    background:#8b4513;

    color:white;

}



.btn-brown:hover{

    background:#663300;

    color:white;

}



</style>


</head>





<body>




<div class="header">

<div class="container">

<h2>

Tambah Kuliner Baru

</h2>


<p>

Masukkan informasi kuliner nusantara

</p>


</div>

</div>









<div class="container">



<div class="form-box">





@if ($errors->any())

<div class="alert alert-danger">


<ul>

@foreach ($errors->all() as $error)


<li>

{{ $error }}

</li>


@endforeach

</ul>


</div>

@endif








<form 

action="/admin"

method="POST"

enctype="multipart/form-data">



@csrf







<label>

Nama Kuliner

</label>


<input

type="text"

name="judul"

placeholder="Contoh: Soto Banjar"

class="form-control mb-3"

required>








<label>

Foto Kuliner

</label>



<input

type="file"

name="gambar"

class="form-control mb-3"

required>









<label>

Deskripsi Kuliner

</label>



<textarea

name="deskripsi"

rows="6"

placeholder="Ceritakan asal, rasa, dan keunikan kuliner..."

class="form-control mb-3"

required></textarea>










<label>

Author

</label>



<input

type="text"

name="author"

placeholder="Nama penulis"

class="form-control mb-3"

required>










<label>

Tanggal Publikasi

</label>



<input

type="date"

name="tanggal"

class="form-control mb-4"

required>









<button 

class="btn btn-brown">


Simpan Kuliner


</button>





<a 

href="/admin"

class="btn btn-secondary">


Kembali


</a>






</form>





</div>



</div>





</body>


</html>