@extends('layouts')

@section('title')
    <h2>Login Form</h2>
@endsection

@section('content')
    <div class="card col-5">
        <div class="card-body">
            <form action="{{route('login')}}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="exampleInputEmail1">Email address</label>
                    <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email">
                    @error('login')
                        <span class="text-danger">{{$message}}</span>
                    @endError
                </div>
                <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" class="form-control" name="password" id="exampleInputPassword1" placeholder="Password">
                    @error('password')
                        <span class="text-danger">{{$message}}</span>
                    @endError
                </div>
              
                <button type="submit" class="btn btn-primary mt-3">Login</button> |
                <a href="{{route('signup')}}" class="btn btn-secondary mt-3">SignUp</a>
            </form>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{$errors->first()}}
                </div>
                
            @endif
        </div>
    </div>
@endsection