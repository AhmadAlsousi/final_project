<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,100..700;1,100..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
{{--    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">--}}
</head>

<body>
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="title-mail">

                <h1>Apply to become a service provider</h1>
            </div>
        </div>
    </div>
    <div class="row ">
        <div class="d-flex">
            <div class="col-6 content-mail">
                <h2>welcom Admin </h2>

                <p>name: {{$provider->name}}</p>
                <p>phone: {{$provider->phone}}</p>
                <p>Shop Name: {{$provider->shop_name}}</p>
                <p>description: {{$provider->description}}</p>


            </div>
{{--            <div class="col-4">--}}
{{--                <img src="{{url('/assets/img/dashboard-requirement-gathering-process.jpg')}}" alt="">--}}
{{--            </div>--}}
        </div>
    </div>
</div>
<style>
    .title-mail {

        text-align: center;
        background-color: chartreuse;
        font-family: sans-serif;
        height: 100px;
        align-items: center;
        padding-top: 20px;

    }

    img {
        max-width: 50%;
    }

    h1 {
        font-weight: 600;
        color: aliceblue;
    }

    h2 {
        color: #10667d;
    }

    .content-mail {
        margin-left: 50px;
        /* background-image: url(../img/dashboard-requirement-gathering-process.jpg); */
        font-weight: 600;
        /* line-height: 200; */
        font-size: 20px;
    }
</style>

</body>
</html>
