@extends('layouts')

@section('title')
    <h2>Signup Now</h2>   
@endsection

@section('content')
    <div class="card col-5">
        <div class="card-body">
                <div class="form-group">
                    <label for="">Name</label>
                    <input type="text" class="form-control" id="name" value="">
                    
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Email</label>
                    <input type="email" class="form-control" id="email" value="">
                    
                </div>
                <div class="form-group">
                    <label for="">Phone</label>
                    <input type="text" class="form-control" id="phone" value="">
                    
                </div>
                <div class="form-group">
                    <label for="">Password</label>
                    <input type="password" class="form-control" id="password" value="">
                    
                </div>
                <button type="submit" class="btn btn-primary mt-3" id="signup">Submit</button>
            
        </div>
    </div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
    $(document).ready(function(){
        $('#signup').on('click',function(){
            var name = $('#name').val();
            var email = $('#email').val();
            var phone = $('#phone').val();
            var password = $('#password').val();

            $.ajax({
                url:'api/signup',
                type:'POST',
                contentType:'application/json',
                data:JSON.stringify({
                    name: name,
                    email:email,
                    phone:phone,
                    password: password
                }),
                success: function(res){
                    console.log(res);
                }
            })

        });
    });
</script>
@endpush
