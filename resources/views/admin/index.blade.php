<!DOCTYPE html>
<html>

<head>

<title>
Dashboard Admin Kuliner
</title>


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

    padding:30px;

    color:white;

}



.box{

    background:white;

    margin-top:30px;

    padding:30px;

    border-radius:20px;


    box-shadow:
    0 10px 25px rgba(0,0,0,.1);

}



.btn-brown{

    background:#8b4513;

    color:white;

}



.btn-brown:hover{

    background:#663300;

    color:white;

}




.food-img{

    width:90px;

    height:70px;

    object-fit:cover;

    border-radius:12px;

}



table{

    vertical-align:middle!important;

}



</style>


</head>



<body>




<!-- HEADER -->


<div class="header">


<div class="container">


<div class="d-flex justify-content-between align-items-center">



<div>


<h2>

Dashboard Admin Kuliner

</h2>



<p>

Kelola informasi kuliner nusantara

</p>


</div>






<form 
action="/logout"
method="POST">


@csrf


<button 
class="btn btn-light">

Logout

</button>


</form>





</div>


</div>


</div>








<!-- CONTENT -->


<div class="container">



<div class="box">






<div class="d-flex justify-content-between mb-4">



<a 
href="/admin/create"
class="btn btn-brown">

+ Tambah Kuliner

</a>






<form method="GET">



<input

type="text"

name="search"

placeholder="Cari kuliner..."

class="form-control">



</form>




</div>









<table class="table table-hover">



<tr>


<th>No</th>

<th>Foto</th>

<th>Nama Kuliner</th>

<th>Author</th>

<th>Tanggal</th>

<th>Aksi</th>



</tr>






@foreach($kuliners as $item)




<tr>



<td>

{{ $loop->iteration }}

</td>





<td>


<img

src="{{ asset('storage/'.$item->gambar) }}"

class="food-img">


</td>






<td>


<b>

{{ $item->judul }}

</b>



</td>






<td>

{{ $item->author }}

</td>






<td>

{{ $item->tanggal }}

</td>







<td>



<a

href="/admin/{{ $item->id }}/edit"

class="btn btn-warning btn-sm">


Edit


</a>






<form

action="/admin/{{ $item->id }}"

method="POST"

style="display:inline;">



@csrf

@method('DELETE')



<button

onclick="return confirm('Yakin ingin menghapus data kuliner ini?')"

class="btn btn-danger btn-sm">


Hapus


</button>




</form>




</td>




</tr>





@endforeach





</table>





</div>



</div>





</body>


</html>