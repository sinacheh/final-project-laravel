@extends('layouts.master')

@section('Mycontent')

<!-- slider-->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div id="carouselExampleCaptions" class="carousel slide">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
                        aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
                        aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
                        aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img id="mecanik" src="/img/mecanik.jpg" class="d-block w-100" alt="carmecanik" height="700">
                        <div class="carousel-caption d-none d-md-block">
                            <h4>تعمیرات خودرو</h4>
                            <h6 class="fs-5">در مجموعه خودروی سعید ما میتوانید از خدمت تعمیر خودرو بهره‌مند شوید.</h6>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="/img/rent.jpg" class="d-block w-100" alt="carrent" height="700">
                        <div class="carousel-caption d-none d-md-block">
                            <h4 class="text-dark">اجاره خودرو</h4>
                            <h6 class="fs-5 text-dark"> اجاره انواع خودرو های ایرانی و خارجی با چک صیادی در مجموعه خودروی سعید</h6>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="/img/carvash.jpg" class="d-block w-100" alt="carcarvash" height="700">
                        <div class="carousel-caption d-none d-md-block">
                            <h4>کارواش و نظافت خودرو</h4>
                            <h6 class="fs-5">انجام خدمات کارواش و صفرشویی در مجموعه خودروی سعید.</h6>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>
</div>
</div>

<!-- why saeed car -->
<div class="container mt-5 mb-5">
    <div class="row mt-3">
        <div class="col">
            <h2 class="fw-bold text-center Hwhy">چرا خودروی سعید...!؟</h2>
        </div>
    </div>
    <div class="row mt-3 g-3">
        <div class="col-12 col-xl-3 col-lg-4 col-md-6 container-fluid mt-4">
            <div class="card wscsm">
                <img src="/img/option.png" class="card-img-top" alt="...">
                <div class="card-body">
                    <h4 class="card-title fw-bold">نصب آپشن</h4>
                    <p class="card-text">نصب آپشن برای خودروهای لوکس مثل بنز، پورشه و .. توسط فرد متخصص به شکل حرفه‌ای در خودروی
                        سعید انجام میشود.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-3 col-lg-4 col-md-6 container-fluid mt-4">
            <div class="card wscsm">
                <img src="/img/handshake.png" class="card-img-top" alt="...">
                <div class="card-body">
                    <h4 class="card-title fw-bold">پشتیبانی</h4>
                    <p class="card-text"> پشتیبانی و ارائه گارانتی نسبت به خدمات و قطعات نصب شده در خودروی سعید به مدت 2 الی 7
                        روز بر روی خودروی شما </p>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-3 col-lg-4 col-md-6 container-fluid mt-4">
            <div class="card wscsm">
                <img src="/img/economy.png" class="card-img-top" alt="...">
                <div class="card-body">
                    <h4 class="card-title fw-bold">اقتصادی</h4>
                    <p class="card-text">ارائه خدمات به صورت اقتصادی و همچنین قبول چک صیادی در مجموعه خودروی سعید به منظور رفاه
                        حال مشتریان</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-3 col-lg-4 col-md-6 container-fluid mt-4">
            <div class="card wscsm">
                <img src="/img/console.png" class="card-img-top" alt="...">
                <div class="card-body">
                    <h4 class="card-title fw-bold">سرگرمی</h4>
                    <p class="card-text">امکانات سرگرمی مانند ps4 و ps5 و فوتبال دستی در مجموعه خودروی سعید مهیا شده‌است که شما
                        عزیزان میتوانید از آن استفاده
                        کنید.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- product-->
<div class="container mt-5 mb-5">
    <div class="row mt-3">
        <div class="col">
            <div class="row mt-3 g-3">
                <h2 class="fw-bold text-center Hwhy" id="Hwhy">خودروهای ما</h2>
                @foreach ($products as $item )
                <div class="col-12 col-xl-3 col-lg-4 col-md-6">
                    <div class="card shadow product-cart h-100 container-fluid">
                        <a href=""><img src="{{$item->photo_addres}}" class="card-img-top img-circle" alt="{{$item->title}}"></a>
                        <div class="card-body">
                            <h6 class="card-title">{{$item->title}}</h6>
                            <p class="card-text">{{$item->description}}
                            </p>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">{{$item->price1}}</li>
                            <li class="list-group-item">{{$item->price2}}</li>
                            <li class="list-group-item">{{$item->price3}}</li>
                        </ul>
                        <div class="card-body">
                            <a href="{{$item->Property_link}}"
                                class="card-link ms-1">مشخصات</a>
                            <a href="{{route('Login')}}" class="card-link">اجاره خودرو</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!--Address-->
<div class="container mt-5 mb-5">
    <div class="row mt-3">
        <div class="col-12">
            <h2 class="fw-bold text-center Hwsh mb-3 " id="Address">آدرس شعب‌ما</h2>
            <table class="table shadow">
                <thead>
                    <tr>
                        <th class="col-2" scope="col">شعب</th>
                        <th class="col-5" scope="col">آدرس</th>
                        <th class="col-4" scope="col">شماره تماس</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shopAddresses as $address)
                    <tr>
                        <td>{{ $address->shop_name }}</td>
                        <td>{{ $address->address }}</td>
                        <td>{{ $address->phone }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- my team -->
<div class="container mb-4">
    <div class="row g-3">
        <h2 id="myteam" class="text-center">تیم‌ما</h2>
        <div class="col-12 col-xl-4 col-lg-6">

            <div>
                <img src="/img/team/rentcar.jpg" class="card-img-top rounded-circle" alt="...">
                <div class="teamp mt-3 rounded">
                    <h3 class="p-2 fw-bold text-center">
                        خانم ولی‌زاده
                    </h3>
                    <p class=" fs-5 text-center card-text p-2 pt-0">
                        مسئول بخش اجاره و هماهنگی خودرو ها<br> تلفن تماس 2554-021</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-4 col-lg-6">
            <div>
                <img src="/img/team/mechanic.jpg" class="card-img-top rounded-circle" alt="...">
                <div class="teamp mt-3 rounded">
                    <h3 class="p-2 fw-bold text-center">
                        آقای پویا فریدون‌نژاد </h3>
                    <p class=" fs-5 text-center card-text p-2 pt-0">
                        مسئول بخش تعمیرات و نصب آپشن<br> تلفن تماس 2555-021</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-4 col-lg-6">
            <div>
                <img src="/img/team/carwashman.jpg" class="card-img-top shadow rounded-circle" alt="...">
                <div class="teamp mt-3 shadow-lg rounded">
                    <h3 class="p-2 fw-bold text-center">
                        آقای محمد گودرزی </h3>
                    <p class=" fs-5 text-center card-text p-2 pt-0">
                        مسئول بخش کارواش و صفرشویی خودرو<br> تلفن تماس 2556-021</p>
                </div>
            </div>
        </div>
    </div>
</div>


<!--footer-->
<footer>
    <div class="container-fluid mt-5 pb-5 footer p-4">
        <div class="row mt-3">
            <div class="col-xl-2">
                <ul id="menu-information1" class="menu">
                    <h3> خدمات:</h3>
                    <li>
                        <a title="اجاره خودرو" href="#" aria-current="page">اجاره خودرو</a>
                    </li>
                    <li>
                        <a title="کرایه خودرو با راننده" href="#">کرایه خودرو
                            با راننده</a>
                    </li>
                    <li>
                        <a title="اجاره ماشین بدون راننده" href="#">اجاره
                            ماشین بدون راننده</a>
                    </li>
                    <li>
                        <a title="کرایه ماشین عروس" href="#">کرایه ماشین عروس</a>
                    </li>
                    <li>
                        <a title="رنت خودرو در کیش" href="#">رنت خودرو در تهران</a>
                    </li>
                    <li>
                        <a title="اجاره خودرو در دبی" href="#">اجاره خودرو در
                            کرج</a>
                    </li>
                    <li>
                        <a title="اجاره خودرو در ترکیه" href="#">اجاره خودرو در
                            قم</a>
                    </li>
                    <li>
                        <a title="تماس با ما" href="#">تماس باما</a>
                    </li>
                </ul>
            </div>
            <div class="h-25 col-xl-4">
                <h3>موقعیت مجموعه:</h3>
                <a
                    href="https://www.google.com/maps/place/JRPV%2BC8H,+Qom,+Qom+Province,+Iran/@34.635991,50.8433691,20.21z/data=!4m6!3m5!1s0x3f93a4b482306b07:0x4d3a4fa86b152ab7!8m2!3d34.6359484!4d50.8434173!16s%2Fg%2F11s_v5ynjv?entry=ttu">
                    <img src="/img/map.png" alt="workaddress"></a>
            </div>
            <div class="col-xl-3">
                <h3>انتقادات و پیشنهادات:</h3>
                <div class="mb-3 p-0">
                    <label for="exampleFormControlInput1" class="form-label">آدرس ایمیل:</label>
                    <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                </div>
                <div class="mb-3 p-0">
                    <label for="exampleFormControlTextarea1" class="form-label">متن شما:</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                </div>
            </div>
            <div class="col-xl-3 mt-5">
                <a href="https://reg.enamad.ir/login"> <img src="/img/enamad-logo.png" alt="enamad-logo"></a>
                <a href="https://samandehi.ir/Pages/HomePage.aspx"> <img src="/img/samandehi-logo.png"
                        alt="samandehi-logo"></a>
            </div>
        </div>
    </div>
    @endsection