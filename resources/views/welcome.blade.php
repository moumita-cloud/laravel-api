<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


</head>
<body>
    <div class="containar col-6 mt-5 ml-5">
         <div class="card ml-4">
            <div class="card-body">
                <div class="form-group">
                    <label for="exampleInputEmail1">Email address</label>
                    <input type="email" class="form-control" name="email" id="email" aria-describedby="emailHelp" placeholder="Enter email">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Password</label>
                    <input type="password" class="form-control" name="password" id="password" aria-describedby="emailHelp" placeholder="Enter password">
                </div>

                <button type="submit" id="loginbtn" class="btn btn-primary">Login</button>
            </div>
        </div>
    </div>
   
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script>
    $(document).ready(function(){
        $('#loginbtn').on('click',function(){
            console.log(52);
            var email = $('#email').val();
            var password = $('#password').val();
            //console.log(email,password);

            $.ajax({
                url: 'api/login',
                type: 'POST',
                contentType:'application/json',
                data: JSON.stringify({
                    email: email,
                    password: password
                }),
                success: function(response){
                    console.log(response);
                    localStorage.setItem('api_token',response.token);
                    window.location.href = "/allpost";
                }

            });
        });
    });
</script>
</body>
</html>