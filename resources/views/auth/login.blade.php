<!DOCTYPE html>
<html>

<head>

<title>
Login Admin Kuliner
</title>


<link 
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<style>

body{

    height:100vh;

    background:
    linear-gradient(
        rgba(0,0,0,.5),
        rgba(0,0,0,.5)
    ),
    url('https://images.unsplash.com/photo-1504674900247-0877df9cc836');

    background-size:cover;
    background-position:center;

    display:flex;

    align-items:center;

    justify-content:center;

    font-family:Georgia, serif;

}



.login-box{

    background:white;

    width:420px;

    padding:40px;

    border-radius:25px;


    box-shadow:
    0 15px 40px rgba(0,0,0,.3);

}



.title{

    text-align:center;

    color:#8b4513;

    font-weight:bold;

    margin-bottom:30px;

}



.btn-login{

    background:#8b4513;

    color:white;

    width:100%;

    padding:12px;

}



.btn-login:hover{

    background:#663300;

    color:white;

}



</style>

</head>



<body>



<div class="login-box">



<h2 class="title">

Admin Kuliner

</h2>




<form method="POST" action="/login">


@csrf



<label>Email Admin</label>


<input

type="email"

name="email"

class="form-control mb-3"

placeholder="Masukkan email"

required>






<label>Password</label>


<input

type="password"

name="password"

class="form-control mb-4"

placeholder="Masukkan password"

required>







<button class="btn btn-login">

Login

</button>




</form>



</div>



</body>


</html>