<style>

body{
font-family:Arial, sans-serif;
background:white;
margin:0;
}

.navbar{
background:#0a3d62;
padding:15px;
color:white;
font-weight:bold;
}

.container{
width:90%;
margin:auto;
margin-top:40px;
display:flex;
justify-content:center;
}

.card{
width:350px;
background:white;
border-radius:8px;
padding:25px;
box-shadow:0 2px 6px rgba(0,0,0,0.1);
border-left:5px solid #1e90ff;
}

input{
width:100%;
padding:8px;
border:1px solid #ccc;
border-radius:5px;
}

button{
background:#1e90ff;
color:white;
border:none;
padding:8px 15px;
border-radius:5px;
cursor:pointer;
width:100%;
}

button:hover{
background:#0c7cd5;
}

h2{
color:#0a3d62;
margin-top:0;
}

.register{
display:block;
margin-top:15px;
text-align:center;
text-decoration:none;
color:#1e90ff;
font-weight:bold;
}

.error{
color:red;
margin-bottom:10px;
}

</style>


<div class="navbar">
Perpustakaan
</div>


<div class="container">

<div class="card">

<h2>Login Perpustakaan</h2>

@if(session('error'))
<p class="error">{{session('error')}}</p>
@endif

<form method="POST" action="/login">
@csrf

Username <br>
<input type="text" name="username">

<br><br>

Password <br>
<input type="password" name="password">

<br><br>

<button type="submit">Login</button>

</form>

<a href="/register" class="register">Register</a>

</div>

</div>