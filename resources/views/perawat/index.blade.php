@extends('perawat.layout.main')

@section('head')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Verdana', sans-serif;
        }
        body {
            display: flex;
            min-height: 100vh;
            /* background: url('https://www.perawat.co.id/wp-content/uploads/2022/12/Situs-Perawat-Dan-Indonesia-1024x561.webp') no-repeat;
            background-size: cover;
            background-position: center; */
            background-color: aliceblue;
            /* justify-content: center; */
            align-items: center;
            flex-direction: column;
        }
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            /* padding: 10px 80px; */
            justify-content: space-between;
            align-items: center;
            z-index: 99;
        }
        .navigation .tgh {
            position: relative;
            font-size: 1.1em;
            color: #162938;
            text-decoration: none;
            font-weight: 500;
            margin-left: 20px;
        }
        .navigation .tgh::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 100%;
            height: 3px;
            background: #162938;
            border-radius: 3px;
            transform-origin: left;
            transform: scaleX(0);
            transition: transform .3s;
        }
        .navigation .tgh:hover::after {
            transform: scaleX(1);
        }
        .navigation .blkg {
            width: 130px;
            height: 50px;
            background: transparent;
            border: 2px solid #162938;
            outline: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.1em;
            color: #162938;
            font-weight: 500;
            margin-left: 40px;
            transition: .5s;
        }
        .navigation .blkg:hover {
            background: #162938;
            color: aliceblue;
        }
        .navigation .blkg2 {
            font-size: 1.1em;
            color: #162938;
            font-weight: 500;
        }
        .navigation .blkg2:hover {
            color: aliceblue;
        }
        .transparent-navbar {
            background-color: #c6e0f5 !important;
            border: none;
        }
        .container {
            display: inline-block;
        }
        .text-container {
            padding: 10px 20px;
            background-color: transparent;
            /* border-radius: 10px; */
            text-align: center;
        }
        .text {
            margin-top: 30px;
            font-size: 2em;
            letter-spacing: 3px;
            text-transform: uppercase;
            border-right: 5px solid;
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
            animation: typing 2s steps(18), cursor .4s step-end infinite alternate, remove-border 0s 2s forwards;
            justify-content: center;
            align-items: center;
        }
        @keyframes cursor {
            50% { border-color: transparent; }
        }
        @keyframes typing {
            from { width: 0; }
            to { width: 100%; }
        }
        @keyframes remove-border {
            to { border-right: none; }
        }
        .blog .heading {
            font-size: 2rem;
            color: #162938;
            text-align: center;
        }
        .blog .box-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }
        .blog .box-container .box {
            width: 17rem;
            margin: 2rem 1rem;
            overflow: hidden;
            border-radius: .5rem;
            box-shadow: 0 .3rem .5rem rgba(0,0,0,0.3);
        }
        .blog .box-container .box img {
            width: 17rem;
            height: 17rem;
            object-fit: cover;
        }
        .blog .box-container .box .content {
            padding: 1rem 1.5rem;
        }
        .blog .box-container .box .content h2 {
            font-size: 1.5rem;
            color: #162938;
        }
        .blog .box-container .box .content p {
            font-size: 1rem;
            color: #162938;
        }
        .review .heading {
            font-size: 2rem;
            color: #162938;
            text-align: center;
            margin-top: 4rem;
        }
        .review .box-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            padding: 2rem 0;
        }
        .review .box-container .box {
            width: 35rem;
            text-align: center;
            padding: 0 2rem;
            margin: 1rem 1.5rem;
            box-shadow: 0 .3rem .5rem rgba(0,0,0,0.3);
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endsection

@section('content')
    <header>
        @include('perawat.components.navbar')
    </header>
    <div class="container py-5 d-flex flex-column justify-content-center align-items-center">
        <div class="text-container">
            <h2 class="text">ASSALAMUALAIKUM, {{ $nama }}</h2>
        </div>
    </div>
    <div class="container blog">
        <h1 class="heading">Blog</h1>

        <div class="box-container">
            <div class="box">
                <img src="https://www.klinikapoteker.com/images/diabetes-new.webp" alt="">

                <div class="content">
                    <h2>Diabetes</h2>
                    <p>A group of diseases that result in too much sugar in the blood (high blood glucose).</p>
                    <a href="https://www.who.int/health-topics/diabetes?gad_source=1&gclid=CjwKCAjwp4m0BhBAEiwAsdc4aEu8ebSyZeEijtXlDlQguPeP29lBn1GbsmEKlWa64hj3ykmHh7yy3BoC8xMQAvD_BwE#tab=tab_1"><button type="button" class="btn btn-primary">Learn More</button></a>
                </div>
            </div>
            <div class="box">
                <img src="https://assets.pikiran-rakyat.com/crop/0x0:0x0/750x500/photo/2021/05/17/3351083851.jpg" alt="">

                <div class="content">
                    <h2>Covid-19 Vaccine</h2>
                    <p>A vaccine intended to provide acquired immunity against coronavirus.</p>
                    <a href="#"><button type="button" class="btn btn-primary">Learn More</button></a>
                </div>
            </div>
            <div class="box">
                <img src="https://tweem.com/.imaging/mte/bootstrap-framework/full/dam/tweem-blog/imagenes/Nuevos-procedimientos-covid19.jpg/jcr:content/Nuevos%20procedimientos%20covid19.jpg" alt="">

                <div class="content">
                    <h2>Prevent Viruses</h2>
                    <p>Prevent the spread of viruses and avoid getting sick with these steps.</p>
                    <a href="https://www.apwuhp.com/10-ways-to-stop-viruses-from-spreading-and-avoid-getting-sick/"><button type="button" class="btn btn-primary">Learn More</button></a>
                </div>
            </div>
        </div>
    </div>

    <div class="container review">
        <h1 class="heading">Our Patient Review</h1>

        <div class="box-container">
            <div class="box">
                <i class="fas fa-quote-left"></i>
                <p>The treatment is so helpful. I hope i can go here again. Thank you for the treatment.</p>
            </div>
            <div class="box">
                <i class="fas fa-quote-left"></i>
                <p>The worker is so kind and nice. I'm satisfied with it. Thank you so much.</p>
            </div>
            <div class="box">
                <i class="fas fa-quote-left"></i>
                <p>I definitely will go this hospital again. Thank you very much for the treatment.</p>
            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
