@extends('admin.layouts.master')

@section('admincontent')

<body>
    <form action="{{route('Login.post')}}" method="POST">
        @csrf
        <div class="container shadow border rounded mt-5 login">
            <div class="row g-5">
                <div class="col-xl-6">
                    <form class="m-5 p-5">
                        <h3 class="text-center mb-3">ورود</h3>
                        @if (session('fail'))
                        <div class="alert alert-danger">{{session('fail')}}</div>
                        @endif
                        <div class="mb-2">
                            <label for="exampleInputEmail1" class="form-label">آدرس ایمیل</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email" Required>
                            <div id="emailHelp" class="form-text">ما هرگز ایمیل شما را دراختیار دیگران قرار نمی‌دهیم</div>
                            @error('email')
                            <div class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">رمزعبور</label>
                            <input type="password" class="form-control" id="exampleInputPassword1" name="password" Required>
                            @error('password')
                            <div class="form-text text-danger">{{$message}}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary mb-0">ورود</button>
                    </form>
                </div>
                <div class="col-xl-6 pt-5">
                    <img class="mt-5 img" src="img/loginpng.png" alt="" width="500" height="500">
                </div>
            </div>
        </div>
    </form>
    @endsection