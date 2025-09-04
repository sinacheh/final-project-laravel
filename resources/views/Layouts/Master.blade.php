<!DOCTYPE html>
<html dir="rtl" lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="/bootstrap-5.3.2-dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/car.css">
    <link rel="shortcut icon" href="/img/android-chrome-512x512.png" type="image/x-icon" />
    <title>خودروی سعید</title>
</head>

<body>
    <!-- navbar -->
    <nav class="navbar shadow navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{route('Home')}}"><img src="/img/logo.jpg" alt="logo" width="200" height="50"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item ms-3  ">
                        <a class="nav-link fs-5 fw-bold active" aria-current="page" href="{{route('Home')}}">صفحه‌اصلی</a>
                    </li>
                    <li class="nav-item ms-3">
                        <a class="nav-link fs-5 fw-bold" href="#Address">شعب ما</a>
                    </li>
                    <li class="nav-item ms-3">
                        <a class="nav-link fs-5 fw-bold" href="#myteam">تیم ما</a>
                    </li>
                    <li class="nav-item ms-3 fw-bold dropdown">
                        <a class="nav-link fs-5 dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            خدمات ما
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">کارواش</a></li>
                            <li><a class="dropdown-item" href="#">تعمیرات خودرو</a></li>
                            <li><a class="dropdown-item" href="#Hwhy">اجاره خودرو</a></li>
                        </ul>
                </ul>
                <nav class="navbar bg-body-tertiary">
                    <div class="container">
                        <nav class="navbar bg-body-tertiary">
                            <div class="container"><a href="{{route('Login')}}">
                                    <button type="button" class="btn btn-primary position-relative me-4 ">
                                        ثبت نام/ورود
                                    </button></a>
                                <a class=" navbar-brand " href=" #">
                                    <img src="/img/icons8-instagram-96.png" alt="Bootstrap" width="40" height="40">
                                </a>
                                <a class="navbar-brand" href="#">
                                    <img src="/img/icons8-telegram-96.png" alt="Bootstrap" width="40" height="40">
                                </a>
                                <a class="navbar-brand" href="#">
                                    <img src="/img/icons8-whatsapp-96.png" alt="Bootstrap" width="40" height="40">
                                </a>
                            </div>
                        </nav>
                    </div>
                </nav>
            </div>
        </div>
    </nav>

    @yield('Mycontent')


    <!-- footer -->
    <div class="container-fluid mt-0 pt-1 footertar ">
        <div class="row">
            <div class="col">
                <div class="col-6">
                    <p>
                        © تمامی حقوق مادی و معنوی این سایت متعلق به مجموعه خودروی سعید می باشد.
                    </p>
                    <p>طراحی و بهینه سازی سایت توسط گنج دیجیتال</p>
                </div>
                <div class="col-6">
                    <p></p>
                </div>
            </div>
        </div>
    </div>

    </footer>

    <script src="/bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>