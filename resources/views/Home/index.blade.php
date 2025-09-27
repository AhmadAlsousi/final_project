<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link rel="stylesheet" href="{{ asset('assets2/css/style.css') }}">

</head>
<body>
<header>

    <nav class="navbar  d-flex flex-colum ">



        <div class="color-nav w-100  pt-3">
            <div class="container ">
                <div class="row w-100 justify-content-between ">
                    <div class="col-lg-2">
                        <img src="assets2/img/header/nav/Logo.png" alt="">
                    </div>

                    <div class="col-lg-3 d-flex">
                        <a class="nav-link mx-3" href="#">Home</a>
                        <a class="nav-link mx-3" href="#">Features</a>
                        <a class="nav-link mx-3" href="#">Pricing</a>
                    </div>

                    <div class="col-lg-3 btn-nav">
                        <button>Contact US</button>
                    </div>
                </div>


            </div>
        </div>

    </nav>
    <div class="page-title">
        <div class="container">
            <div class="row padding-title">
                <div class="col-lg-6">
                    <h1>System Requirements Specifications</h1>
                </div>
                <div class="col-lg-6">

                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row mt-5 mb-5">
            <div class="col-lg-6 height">
                <img src="assets2/img/—Pngtree—white-collar workers use tablet to_1493429.jpg" alt="">
            </div>
            <div class="col-lg-6 page2">
                <h2><b>About us</b></h2>
                <p class="mt-5">
                    From cozy cottages to luxurious estates, our dedicated team guides
                    you through every step of the journey, ensuring your dream home
                    becomes a reality
                </p>

            </div>
        </div>
    </div>
    </div>
</header>
<main>
    <div class="container">
        <div class="row margin-t">

            <div class="container">
                <div class="row mb-5">
                    <div class="col-lg-12 mt-5">
                        <h2>Top Picks</h2>
                        <!-- Slider main container -->
                        <div class="swiper">
                            <!-- Additional required wrapper -->
                            <div class="swiper-wrapper">
                                <!-- Slides -->
                                @foreach($sliders as $slider)
                                <div class="swiper-slide mx-2">
                                    <div class="height-img">
                                        <div class="d-flex flex-colum w-img  ">
                                            <img src="{{ $slider->getFirstMediaUrl(\App\Enum\Image\SliderEnum::Slider->value) }}" >

                                            <div class="color-span">
                                                <span>{{$slider->title}} </span>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                @endforeach




                            </div>

                        </div>
                    </div>
                </div>
            </div>
</main>




<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
<script>
    const swiper = new Swiper('.swiper', {
        // Optional parameters
        //   direction: 'vertical',
        loop: true,

        // If we need pagination


        // Navigation arrows

        slidesPerView: 3,
        // And if we need scrollbar
        scrollbar: {
            el: '.swiper-scrollbar',
        },
    });
</script>
</body>
</html>
