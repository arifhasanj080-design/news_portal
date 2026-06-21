<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
          integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/assets/owl.theme.default.min.css">

    <title>Daily News</title>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark bg-dark text-white" >
    <div class="container">
        <a href="#" class="navbar-brand d-flex align-items-center gap-3">
            <img src="assets/image/DailyNewsBD.png" alt="" class=" img-fluid" height="100" width="100" >
            <div class="col-md-6 d-flex align-items-center">
                <h5 class="fs-6"> dailynewsbd.online | দেশ ও মানুষের কল্যাণে</h5>
            </div>
        </a>
        <div class="ms-auto">
            <div class="me-3">
                <a href="#" class="text-white"><i class="fa-brands fa-facebook fs-3"></i></a>
                <a href="#" class="text-danger"><i class="fa-brands fa-youtube fs-3"></i></a>
                <a href="#" class="text-white"><i class="fa-brands fa-x-twitter fs-3"></i></a>
                <a href="#" class="text-white"><i class="fa-brands fa-linkedin fs-3"></i></a>
                <a href="#" class="text-white"><i class="fa-brands fa-tiktok fs-3"></i></a>
            </div>
        </div>
        <button type="button" class="btn btn-danger rounded" id="menu">English</button>
    </div>
</nav>

<!--  subnavbar-->

<nav class="navbar navbar-expand-md  bg-warning text-dark" >
    <div class="container">
        <a href="#" class="navbar-brand"><i class="fa-solid fa-house "></i></a>
        <button type="button" class="navbar-toggler" data-bs-target="#menu" data-bs-toggle="collapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav">
                <li><a href="#" class="nav-link">জাতীয়</a></li>
                <li><a href="#" class="nav-link">রাজনীতি</a></li>
                <li><a href="#" class="nav-link">অর্থনীতি</a></li>
                <li><a href="#" class="nav-link">রাজধানী</a></li>
                <li><a href="#" class="nav-link">সারাদেশ</a></li>
                <li><a href="#" class="nav-link">আন্তর্জাতিক</a></li>
                <li><a href="#" class="nav-link">বিনোদন</a></li>
                <li><a href="#" class="nav-link">খেলাধুলা</a></li>
                <li><a href="#" class="nav-link">চাকরি</a></li>
            </ul>
            <div class="d-flex align-items-center ms-auto">
                <span class="text-white me-2 small"><a href="#"><i class="fas fa-bars"></i></a>
                    সবখবর</span>
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control"placeholder="আপনার চিন্তা তথ্য অনুসন্ধান">
                    <button class="btn btn-light" type="button"><i class="fas fa-search"></i></button>
                </div>
            </div>
        </div>
    </div>
</nav>

<section class="py-0 mt-2 my-0">
    <div class="container">
        <div class="row clearfix">
            <div class="col-md-2">
                <div class="bg-danger text-white px-3 py-1 fw-bold shadow-sm">সর্বশেষ সংবাদ</div>
            </div>
            <div class="col-md-10 col-overflow-hidden">
                <marquee behavior="scroll" direction="left" scrollamount="6" onmouseover="this.stop();" onmouseout="this.start();" loop="infinite">
                    <a href="#" class="text-decoration-none d-inline-block shadow-none " style="margin-right: 250px;"><i class="fas fa-play-circle text-danger ms-1">নিয়ন ডলার দেশে বিক্রয়লব্ধ</i></a>
                    <a href="#" class="text-decoration-none d-inline-block shadow-none " style="margin-right: 250px;"><i class="fas fa-play-circle text-danger ms-1">কলেজ থেকে চলে গিয়ে চলবেন না</i></a>
                    <a href="#" class="text-decoration-none d-inline-block shadow-none" style="margin-right: 250px;"><i class="fas fa-play-circle text-danger ms-2">দাবি আদায় না হওয়া পযন্ত শাজাহান </i></a>
                    <a href="#" class="text-decoration-none d-inline-block shadow-none" style="margin-right: 250px;"><i class="fas fa-play-circle text-danger ms-3">দাবি আদায় না হওয়া পযন্ত শাজাহান </i></a>
                    <a href="#" class="text-decoration-none d-inline-block shadow-none" style="margin-right: 250px;"><i class="fas fa-play-circle text-danger ms-1">দাবি আদায় না হওয়া পযন্ত শাজাহান </i></a>
                </marquee>
            </div>
        </div>
    </div>
</section>


<section class="py-2 ">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <div class="card border-0 h-100">
                    <img src="assets/image/head.png" alt="" class="card-img-top object-fit-cover" >
                </div>
            </div>
            <div class="col-md-5">
                <div class="card border-0">
                    <h3>দাবি আদায় না হলে রাজপথ ছাড়বেন না
                        নার্সিং শিক্ষার্থীরা</h3>
                </div>
                <div class="row">
                    <div class="col-12 d-flex gap-2 align-items-lg-stretch">
                        <div class="col-4">
                            <div class="card">
                                <img src="assets/image/killer-hasina.jpeg" alt="">
                            </div>
                            <div class="card-header mt-2">
                                <h6>আয়রে ভোলা খেয়াল-
                                    বহুকাল হইলো</h6>
                            </div>
                            <div class="card-body">
                                <p>হায়রে করুণ হায়, এখনি যে সবে জাগিয়া উঠিবে প্রভাতের কিনারায়। এখন হইবে লোক জানাজানি,</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card">
                                <img src="assets/image/youns.webp" alt="" class="">
                            </div>
                            <div class="card-header mt-2">
                                <h6>চীন বাংলাদেশ সম্পর্ক
                                    আর গভীর হবে</h6>
                            </div>
                            <div class="card-body">
                                <p>হায়রে করুণ হায়, এখনি যে সবে জাগিয়া উঠিবে প্রভাতের কিনারায়। এখন হইবে লোক জানাজানি,</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card">
                                <img src="assets/image/collabration.jpg" alt="">
                            </div>
                            <div class="card-header mt-2">
                                <h6>আয়রে ভোলা খেয়াল-
                                    বহুকাল হইলো</h6>
                            </div>
                            <div class="card-body">
                                <p>হায়রে করুণ হায়, এখনি যে সবে জাগিয়া উঠিবে প্রভাতের কিনারায়। এখন হইবে লোক জানাজানি,</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="py-0">
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12 mb-3">
                <h5 class="text-danger border-bottom pb-2">প্রধান খবরগুলা</h5>
            </div>
        </div>
        <div class="row row-cols-1 row-cols-md-5 g-3">
            <div class="col ">
                <div class="card border-0 h-100">
                    <img src="assets/image/bd%20bank.jpeg" alt="" class=" card-image-top w-100 object-fit-cover">
                    <div class="card-body">
                        <p>শিক্ষকদের বেতন দিতে খোলা থাকবে চার ব্যাংক, লেনদেন ১০-১২</p>
                    </div>
                </div>
            </div>
            <div class="col ">
                <div class="card border-0 h-100">
                    <img src="assets/image/cash.jpeg" alt="" class="w-100 object-fit-cover">
                    <div class="card-body">
                        <p>ঈদের আগে এলো দুই দিনে এলো আড়্যাই হাজার কোটি টাকা ।</p>
                    </div>
                </div>
            </div>
            <div class="col ">
                <div class="card border-0 h-100">
                    <img src="assets/image/shop.jpg" alt="" class="w-100 object-fit-cover">
                    <div class="card-body">
                        <p>শেষ মুহূর্তের কেনাকেটাই ব্যাস্ত রাজধানী</p>
                    </div>
                </div>
            </div>
            <div class="col ">
                <div class="card border-0 h-100">
                    <img src="assets/image/eid.jpg" alt="" class="w-100 object-fit-cover">
                    <div class="card-body">
                        <p>দ্য ফরেন পলিসির করা 'প্রতিরক্ষা ও নিরাপত্তা'</p>
                    </div>
                </div>
            </div>
            <div class="col ">
                <div class="card border-0 h-100">
                    <img src="assets/image/gohome.png" alt="" class="w-100 object-fit-cover">
                    <div class="card-body">
                        <p>এবার বাড়ি ফেরার পালা</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-0">
    <div class="container">
        <div class="row row-cols-1 g-0">
            <div class="col-12">
                <img src="assets/image/gp.png" alt="" class="w-100 object-fit-cover">
            </div>
        </div>
    </div>
</section>

<section class="py-3 " style="margin-bottom: -50px">
    <div class="container">
        <div class="row my-0 h-auto justify-content-center">
            <div class="col-md-8">
                <h5 class="text-danger border-bottom pb-2 mb-3">রাজনীতি</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-0">
                            <img src="assets/image/w.jpg" alt="" class="card-img-top object-fit-cover">
                            <div class="card card-body border-0">
                                <h5>Masked Female Hamas Supporters Attend Hamas lorem psum kk offf</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row row-cols-2">
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/newmarket.jpg" alt="" class="card-img-top object-fit-cover">
                                    <p>lorem ipusm is the best
                                        provider so why not</p>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/newmarket.jpg" alt="" class="card-img-top object-fit-cover">
                                    <p>lorem ipusm is the best
                                        provider so why not</p>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/newmarket.jpg" alt="" class="card-img-top object-fit-cover">
                                    <p>lorem ipusm is the best
                                        provider so why not</p>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/newmarket.jpg" alt="" class="card-img-top object-fit-cover">
                                    <p>lorem ipusm is the best
                                        provider so why not</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row row-cols-1 row-cols-md-3 mt-3">
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/fish.webp" alt="" class="card-img-top object-fit-cover" style="height: 200px">
                                    <div class="card-body">
                                        <p>Lorem dragoon fruits</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/strom.webp" alt="" class="card-img-top object-fit-cover" style="height: 200px">
                                    <div class="card-body">
                                        <p>Lorem dragoon fruits</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/rojo.webp" alt="" class="card-img-top object-fit-cover" style="height: 200px">
                                    <div class="card-body">
                                        <p>Lorem dragoon fruits</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h5 class="text-danger border-bottom pb-2 mb-2"></h5>
                    <div class="container">
                        <div class="row g-4 mb-2 mt-1">
                            <div class="col-md-12">
                                <div class="p-0">
                                    <img src="assets/image/vission.jpg" alt="" class="rounded shadow-sm img-fluid w-100 d-block "
                                         style="height: 200px;object-fit:fill">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <h5 class="text-danger border-bottom pb-2">সারাদেশ</h5>
                <div class="row">
                    <div class="col">
                        <div class="card border-0">
                            <img src="assets/image/pol.jpg" alt="" class="card-img-top object-fit-cover">
                            <div class="card-body">
                                <p>ডাকে কেয়াবনে ফুল-মঞ্জরি ঘন-দেয়া সম্পাতে, মাটির বুকেতে....</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-0">
                            <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                            <div class="card-body">
                                <p>ঈদের আগে এলো দুই দিনে এলো আড়্যাই হাজার কোটি টাকা ।</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0">
                            <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                            <div class="card-body">
                                <p>ঈদের আগে এলো দুই দিনে এলো আড়্যাই হাজার কোটি টাকা ।</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0">
                            <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                            <div class="card-body">
                                <p>ঈদের আগে এলো দুই দিনে এলো আড়্যাই হাজার কোটি টাকা ।</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0">
                            <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                            <div class="card-body">
                                <p>ঈদের আগে এলো দুই দিনে এলো আড়্যাই হাজার কোটি টাকা ।</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card card-header bg-dark rounded">
                            <p class="text-center  text-white">আরো খবর</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="py-0 mt-5 mb-4">
    <div class="container">
        <div class="row row-cols-1 g-0">
            <div class="col-12">
                <img src="assets/image/gp.png" alt="" class="w-100 object-fit-cover">
            </div>
        </div>
    </div>
</section>

<section class="py-0">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="owl-carousel owl-theme">
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v2.png" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v4.png" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>





<section class="py-0">
    <div class="container">
        <div class="row row-cols-1 g-0">
            <div class="col-12">
                <img src="assets/image/gp.png" alt="" class="w-100 object-fit-cover">
            </div>
        </div>
    </div>
</section>

<section class="py-3">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h5 class="text-danger border-bottom pb-2 mb-3">রাজনীতি</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-0">
                            <img src="assets/image/w.jpg" alt="" class="card-img-top object-fit-cover">
                        </div>
                        <div class="card-body">
                            <h5>Masked Female Hamas Supporters Attend Hamas lorem psum kk offf</h5>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row row-cols-2">
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/newmarket.jpg"  alt="" class="card-img-top object-fit-cover">
                                    <p>lorem ipusm is the best
                                        provider so why not</p>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/newmarket.jpg"  alt="" class="card-img-top object-fit-cover">
                                    <p>lorem ipusm is the best
                                        provider so why not</p>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/newmarket.jpg"  alt="" class="card-img-top object-fit-cover">
                                    <p>lorem ipusm is the best
                                        provider so why not</p>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/newmarket.jpg"  alt="" class="card-img-top object-fit-cover">
                                    <p>lorem ipusm is the best
                                        provider so why not</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <h5 class="text-danger border-bottom pb-2 mb-3">রাজনীতি</h5>
                <div class="row">
                    <div class="col">
                        <div class="card border-0">
                            <img src="assets/image/s.png" alt="" class="card-img-top object-fit-cover">
                            <p>ডাকে কেয়াবনে ফুল-মঞ্জরি ঘন-দেয়া ....</p>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col">
                        <div class="card border-0">
                            <img src="assets/image/s.png" alt="" class="card-img-top object-fit-cover">
                            <p>ডাকে কেয়াবনে ফুল-মঞ্জরি ঘন-দেয়া ....</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-0 mb-2">
    <div class="container">
        <div class="row row-cols-1 g-0">
            <div class="col-12">
                <img src="assets/image/ghore.png" alt="" class="w-100 object-fit-cover">
            </div>
        </div>
    </div>
</section>

<section class="py-2">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h5 class="text-danger border-bottom pb-2 px-3 mb-3">অর্থনীতি</h5>
                <div class="row">
                    <div class="col-12 col-md-3">
                        <div class="card border-0">
                            <img src="assets/image/newmarket.jpg" alt="" class="card-img-top object-fit-cover">
                            <p>lorem ipusm is the best
                                provider so why not</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card border-0">
                            <img src="assets/image/newmarket.jpg" alt="" class="card-img-top object-fit-cover">
                            <p>lorem ipusm is the best
                                provider so why not</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card border-0">
                            <img src="assets/image/newmarket.jpg" alt="" class="card-img-top object-fit-cover">
                            <p>lorem ipusm is the best
                                provider so why not</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card border-0">
                            <img src="assets/image/newmarket.jpg" alt="" class="card-img-top object-fit-cover">
                            <p>lorem ipusm is the best
                                provider so why not</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="row">
                    <div class="col mt-5">
                        <div class="card border-0">
                            <img src="assets/image/hel.png" alt="" class="card-img-top object-fit-cover ">
                            <p>ঈদের আগে এলো দুই দিনে এলো আড়্যাই হাজার কোটি টাকা ।</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-0">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h5 class="text-danger border-bottom pb-2 mb-3">বিনোদন</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-0">
                            <img src="assets/image/marrige.jpg" alt="" class="card-img-top object-fit-cover">
                            <p>‘যার বিয়ে তার খোঁজ নাই, পাড়াপড়শির ঘুম নাই’। শুনতে যেমনই হোক, এটাই বাস্তব এবং স্বাভাবিকও। কারণ,</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row row-cols-2">
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/mobi.avif"  alt="" class="card-img-top object-fit-cover">
                                    <p>Watching movies with subtitles can enhance your viewing experience, especial</p>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/mim.jpeg"  alt="" class="card-img-top object-fit-cover">
                                    <p>According to reports, small screen popular actor Mehazabien Chowdhury was</p>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/doyel_biswas_1.avif"  alt="" class="card-img-top object-fit-cover">
                                    <p>Adhora Khan epitomizeshas swiftly carved he</p>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card border-0">
                                    <img src="assets/image/s.webp"  alt="" class="card-img-top object-fit-cover" >
                                    <p>আর্চারির জুটির পর এবার জীবনের জুটি। তীর ধনুক নিয়ে আর্চারির</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <h5 class="text-danger border-bottom pb-2 px-3 mb-3">খেলাধুলা</h5>

                <div id="miniCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="assets/image/oo.png" class="d-block w-100" alt="Image 1">
                        </div>
                        <div class="carousel-item">
                            <img src="assets/image/obosad.jpg" class="d-block w-100 " alt="Image 2">
                        </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#miniCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#miniCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>

            </div>
        </div>
    </div>
</section>


<section class="py-0 mt-1 mb-3">
    <div class="container">
        <div class="row row-cols-1 g-0">
            <div class="col-12">
                <img src="assets/image/gp.png" alt="" class="w-100 object-fit-cover">
            </div>
        </div>
    </div>
</section>

<section class="py-0">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h5 class="text-danger border-bottom pb-2 px-3 mb-3">খেলাধুলা</h5>
                <div class="row row-cols-2 ">
                    <div class="col-12 col-md-3">
                        <div class="card border-0 h-100">
                            <img src="assets/image/spo.jpg" alt="" class="card-img-top object-fit-cover" style="height: 180px;">
                            <h5>অধিনায়কত্ব ছেড়ে দিতে</h5>
                            <p>তিন সংস্করণেই বাংলাদেশ ক্রিকেট দলের তার পারফরম্যান্স, টিম কীভাবে চালাচ্ছে, এটা আমি</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card border-0 h-100">
                            <img src="assets/image/foot.jpeg" alt="" class="card-img-top object-fit-cover" style="height: 180px;">
                            <div class="card-body">
                                <h5>অধিনায়কত্ব ছেড়ে দিতে</h5>
                                <p>তিন সংস্করণেই বাংলাদেশ ক্রিকেট দলের তার পারফরম্যান্স, টিম কীভাবে চালাচ্ছে, এটা আমি</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card border-0 h-100">
                            <img src="assets/image/spo.jpg" alt="" class="card-img-top object-fit-cover" style="height: 180px;">
                            <h5>অধিনায়কত্ব ছেড়ে দিতে</h5>
                            <p>তিন সংস্করণেই বাংলাদেশ ক্রিকেট দলের তার পারফরম্যান্স, টিম কীভাবে চালাচ্ছে, এটা আমি</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card border-0 h-100">
                            <img src="assets/image/foot.jpeg" alt="" class="card-img-top object-fit-cover" style="height: 180px;">
                            <h5>অধিনায়কত্ব ছেড়ে দিতে</h5>
                            <p>তিন সংস্করণেই বাংলাদেশ ক্রিকেট দলের তার পারফরম্যান্স, টিম কীভাবে চালাচ্ছে, এটা আমি</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-2">
                <h5 class="text-danger border-bottom pb-2 px-3 mb-3">খেলাধুলা</h5>
                <div class="row">
                    <div class="col col-12">
                        <div class="card border-0 ">
                            <img src="assets/image/g.png" alt="" class="card-img-top object-fit-cover" style="height: 180px;">
                        </div>
                    </div>
                </div>
                <div class="row mb-5">
                    <div class="col col-12">
                        <div class="card border-0 ">
                            <img src="assets/image/g2.png" alt="" class="card-img-top object-fit-cover" style="height: 180px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="row row-cols-lg-5">
                <div class="col-md-3 ">
                    <div class="card border-0">
                        <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                        <h6>কেন্দ্রীয় ব্যাংকের</h6>
                        <p>বাংলাদেশের রেটিং পুনর্বিবেচনার আহ্বান</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0">
                        <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                        <h6>কেন্দ্রীয় ব্যাংকের</h6>
                        <p>বাংলাদেশের রেটিং পুনর্বিবেচনার আহ্বান</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0">
                        <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                        <h6>কেন্দ্রীয় ব্যাংকের</h6>
                        <p>বাংলাদেশের রেটিং পুনর্বিবেচনার আহ্বান</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0">
                        <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                        <h6>কেন্দ্রীয় ব্যাংকের</h6>
                        <p>বাংলাদেশের রেটিং পুনর্বিবেচনার আহ্বান</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0">
                        <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                        <h6>কেন্দ্রীয় ব্যাংকের</h6>
                        <p>বাংলাদেশের রেটিং পুনর্বিবেচনার আহ্বান</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-0 mt-1">
    <div class="container">
        <div class="row row-cols-1 g-0">
            <div class="col-12">
                <img src="assets/image/bkash.png" alt="" class="w-100 object-fit-cover">
            </div>
        </div>
    </div>
</section>

<section class="py-0">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h5 class="text-danger border-bottom pb-2 px-3 mb-3">লাইফস্টাইল</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-0">
                            <img src="assets/image/orange.png" alt="" class="card-img-top object-fit-cover">
                            <h5 class="mt-4">কমলা রঙ্গন ফুল বাগানের অতি পরিচিত একটি ফুলের নাম। এটি একটি</h5>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0">
                            <img src="assets/image/oo.png" alt="" class="card-img-top object-fit-cover">
                            <h5 class="mt-4">টিগ বা অবসাদ কি? ফ্যাটিগ ফ্যাটিগফ্যাটিগ ফ্যাটিগ ফ্যাটিগ অবসাদ ফ্যাটিগ ফ্যাটিগ</h5>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="row row-cols-lg-5">
                            <div class="col-md-3 ">
                                <div class="card border-0">
                                    <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                                    <h6>কেন্দ্রীয় ব্যাংকের</h6>
                                    <p>বাংলাদেশের রেটিং পুনর্বিবেচনার আহ্বান</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0">
                                    <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                                    <h6>কেন্দ্রীয় ব্যাংকের</h6>
                                    <p>বাংলাদেশের রেটিং পুনর্বিবেচনার আহ্বান</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0">
                                    <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                                    <h6>কেন্দ্রীয় ব্যাংকের</h6>
                                    <p>বাংলাদেশের রেটিং পুনর্বিবেচনার আহ্বান</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0">
                                    <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                                    <h6>কেন্দ্রীয় ব্যাংকের</h6>
                                    <p>বাংলাদেশের রেটিং পুনর্বিবেচনার আহ্বান</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0">
                                    <img src="assets/image/bd%20bank.jpeg" alt="" class="card-img-top object-fit-cover">
                                    <h6>কেন্দ্রীয় ব্যাংকের</h6>
                                    <p>বাংলাদেশের রেটিং পুনর্বিবেচনার আহ্বান</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <h5 class="text-danger mb-4">ফিচার ছবিঘোর</h5>
                <div class="row">
                    <div class="col">
                        <div class="card border-0">
                            <img src="assets/image/mobile.jpeg" alt="" class="card-img-top object-fit-cover">
                            <p>হ্যান্ডসেটটি ফ্লিপকার্ট এবং মটোরোলা ভারতীয় ওয়েবসাই</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border-0">
                            <img src="assets/image/mobile.jpeg" alt="" class="card-img-top object-fit-cover">
                            <p>হ্যান্ডসেটটি ফ্লিপকার্ট এবং মটোরোলা ভারতীয় ওয়েবসাই</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card border-0">
                            <img src="assets/image/mobile.jpeg" alt="" class="card-img-top object-fit-cover">
                            <p>হ্যান্ডসেটটি ফ্লিপকার্ট এবং মটোরোলা ভারতীয় ওয়েবসাই</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-0">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h5 class="text-danger border-bottom pb-1 px-3 mb-3">শিক্ষা</h5>
                <div class="owl-carousel owl-theme">
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v2.png" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v4.png" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


<section class="py-0">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h5 class="text-danger border-bottom pb-0 px-3 mb-2">ইসলাম</h5>
                <div class="owl-carousel owl-theme">
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v2.png" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v4.png" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-0">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h5 class="text-danger border-bottom pb-2 px-3 mt-4 mb-4">ফিচার ছবিঘোর</h5>
                <div class="row align-items-stretch">
                    <div class="col-md-8">
                        <div id="carousel" class="carousel slide" data-bs-touch="false">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="assets/image/fish.webp" class="d-block w-100" alt="">
                                    <p>ছরোয়ার হোসেন বিশ্বাস ওরফে বাবুর (৪৫) বাড়ি রাজবাড়ী সদর উপজেলার রামকান্তপুর ইউনিয়নের চরবাগমারা গ্রামে। দুই বিঘা জমিতে কমলা চাষের পাশাপাশি .</p>
                                </div>
                                <div class="carousel-item">
                                    <img src="assets/image/strom.webp" class="d-block w-100" alt="">
                                    <p>ছরোয়ার হোসেন বিশ্বাস ওরফে বাবুর (৪৫) বাড়ি রাজবাড়ী সদর উপজেলার রামকান্তপুর ইউনিয়নের চরবাগমারা গ্রামে। দুই বিঘা জমিতে কমলা চাষের পাশাপাশি .</p>
                                </div>
                                <div class="carousel-item">
                                    <img src="assets/image/orange.png" class="d-block w-100" alt="">
                                    <p>ছরোয়ার হোসেন বিশ্বাস ওরফে বাবুর (৪৫) বাড়ি রাজবাড়ী সদর উপজেলার রামকান্তপুর ইউনিয়নের চরবাগমারা গ্রামে। দুই বিঘা জমিতে কমলা চাষের পাশাপাশি .</p>
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="row mb-5">
                            <div class="col-12">
                                <div class="card border-0">
                                    <img src="assets/image/orange.png" alt="" class="card-img-top object-fit-cover">
                                    <p>কমলা রঙ্গন ফুল বাগানের অতি পরিচিত একটি ফুলের নাম। এটি একটি</p>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4 mb-3">
                            <div class="col-12">
                                <div class="card border-0">
                                    <img src="assets/image/orange.png" alt="" class="card-img-top object-fit-cover">
                                    <p>কমলা রঙ্গন ফুল বাগানের অতি পরিচিত একটি ফুলের নাম। এটি একটি</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-0 mb-2">
    <div class="container">
        <div class="row row-cols-1 g-0">
            <div class="col-12">
                <img src="assets/image/bkash.png" alt="" class="w-100 object-fit-cover">
            </div>
        </div>
    </div>
</section>

<section class="py-0">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="owl-carousel owl-theme">
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v2.png" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v4.png" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="card">
                            <div class="card-body">
                                <img src="assets/image/v5.jpg" alt="" class="card-img-top" height="200px">
                                <hr>
                                <p>Reliance Gets .$2.98  Billion Loan,India's  Briggest Since 2023</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


<div class="footer-top-bar bg-warning py-2">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <div class="footer-logo">
                <img src="assets/image/DailyNewsBD.png" alt="Daily News" style="height: 40px;">
            </div>

            <div class="footer-link">
                <span class="fw-bold px-3 border-start border-dark">dailynewsbd.online</span>
            </div>

            <div class="footer-slogan">
                <span class="fw-bold px-3 border-start border-dark">দেশ ও মানুষের কল্যাণে</span>
            </div>
        </div>
    </div>
</div>


<section class="py-2 bg-dark">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="card bg-dark text-white border-0 mx-auto">
                    <h5 class="text-center">Contact details</h5>
                    <div class="card-body">
                        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vero quae iste sed tenetur sapiente velit amet quasi tempora placeat odit?</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark text-white border-0 mx-auto">
                    <h5 class="text-center">About Us</h5>
                    <div class="card-body">
                        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vero quae iste sed tenetur sapiente velit amet quasi tempora placeat odit?</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-dark text-white border-0 mx-auto">
                    <h5 class="text-center">Cheif Editor</h5>
                    <div class="card-body">
                        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vero quae iste sed tenetur sapiente velit amet quasi tempora placeat odit?</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/owl.carousel.min.js"></script>
<script src="assets/js/bootstrap.bundle.js"></script>
<script>
    $('.owl-carousel').owlCarousel({
        loop: true,
        margin: 15,
        nav: true,
        dots: false,
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,

        responsive: {
            0: {
                items: 1   // mobile
            },
            768: {
                items: 2   // tablet
            },
            992: {
                items: 4   // desktop
            }
        }
    });

</script>

</body>
</html>
