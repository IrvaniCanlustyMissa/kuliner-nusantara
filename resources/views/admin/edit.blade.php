<!DOCTYPE html>
<html>

<head>

<title>Edit Kuliner</title>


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




.preview-img{


    width:250px;

    height:180px;

    object-fit:cover;

    border-radius:15px;

    margin-bottom:20px;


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





<!-- HEADER -->


<div class="header">


<div class="container">


<h2>

Edit Informasi Kuliner

</h2>


<p>

Perbarui data kuliner nusantara

</p>



</div>


</div>







<!-- FORM -->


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

action="/admin/{{ $kuliner->id }}"

method="POST"

enctype="multipart/form-data">



@csrf

@method('PUT')







<label>

Nama Kuliner

</label>



<input

type="text"

name="judul"

value="{{ $kuliner->judul }}"

class="form-control mb-3"

required>








<label>

Foto Saat Ini

</label>


<br>



<img

src="{{ asset('storage/'.$kuliner->gambar) }}"

class="preview-img">







<br>



<label>

Ganti Foto Kuliner

</label>



<input

type="file"

name="gambar"

class="form-control mb-3">



<small class="text-muted">

Kosongkan jika tidak ingin mengganti gambar

</small>






<br><br>







<label>

Deskripsi Kuliner

</label>



<textarea

name="deskripsi"

rows="6"

class="form-control mb-3"

required>{{ $kuliner->deskripsi }}</textarea>









<label>

Author

</label>



<input

type="text"

name="author"

value="{{ $kuliner->author }}"

class="form-control mb-3"

required>









<label>

Tanggal Publikasi

</label>




<input

type="date"

name="tanggal"

value="{{ $kuliner->tanggal }}"

class="form-control mb-4"

required>









<button 

class="btn btn-brown">


Update Kuliner


</button>






<a

href="/admin"

class="btn btn-secondary">


Kembali


</a>





</form>




</div>



</div>





<br><br>




</body>


</html>