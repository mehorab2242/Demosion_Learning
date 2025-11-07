<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Delex – About</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <style>
        *{
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body{
            font-family: "Open Sans", sans-serif;
        }
        header{
            height: 50px;
            width: auto;
            background-color: #e2e8f0;
            border-bottom: 1px solid #ececec;
        }
        .logo{
            text-align: center;
            float: left;
            padding-left: 30px;
            padding-top: 10px;
            color: #ff6a00;
            font-family: SansSerif, sans-serif;
            font-size: 30px;
            font-weight: 700;
        }
        .nav{
            padding-top: 15px;
            padding-right: 30px;
            display: flex;
            float: right;
            gap: 20px;
        }
        .nav a{
            font-weight: 400;
            opacity: 0.8;
            color: black;
            text-decoration: none;
        }
        .nav a:hover,
        .nav a.active{
            opacity: 1;
            color: orangered;
        }
        .container {
            max-width:1400px;
            margin:auto;
            padding:40px 16px;
        }
        .two-col{
            display: grid;
            grid-template-columns: 60% 40% ;
            gap: 40px;
        }
        .col {
            flex:1;
        }

        .kicker {
            color: #ff6a00;
            font-weight:700;
            margin-bottom:8px; }
        .title {
            font-size:30px;
            font-weight:600;
            margin-bottom:10px;
        }
        .underline {
            width:120px;
            height:5px;
            background: #ff6a00;
            border-radius:4px;
            margin:8px 0 16px;
        }
        .lead {
            color:#6b6b6b;
            margin-bottom:20px;
        }
        .features {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:15px;
            margin-bottom:24px;
        }
        .feature {
            display:flex;
            gap:10px;
            font-weight:600;
        }
        .call-box {
            display:flex;
            align-items:center;
            gap:14px;
            margin-bottom:22px;
        }
        .call-icon {
            width:50px;
            height:50px;
            background:#ff6a00;
            color:#fff; display:flex;
            align-items:center;
            justify-content:center;
            border-radius:8px;
        }

        .phone {
            color:#ff6a00;
            font-weight:800;
            margin-top:4px;
        }
        .btn {
            background:#ff6a00;
            color:#fff;
            padding:12px 20px;
            border-radius:8px;
            text-decoration:none;
            display:inline-block;
            margin-bottom:20px;
        }
        .btn:hover {
            opacity:0.7;
        }

        footer {
            margin-top:10px;
            text-align: center;
            color:#ff6a00;
            font-size:18px;
            text-transform: uppercase;
            font-weight:700;
        }

    </style>
</head>
<body>

<!-- HEADER -->
<header>
    <div class="nav-wrap">
        <div class="logo">Delex</div>
        <nav class="nav">
            <a href="/">HOME</a>
            <a class="active" href="/about">ABOUT</a>
            <a href="#">SERVICES</a>
            <a href="#">BLOG</a>
            <a href="#">PAGES</a>
            <a href="#">CONTACT</a>
        </nav>
    </div>
</header>

<!--  ABOUT SECTION  -->
<main class="container">
    <section class="two-col">
        <!-- LEFT COLUMN -->
        <div class="col">
            <div class="kicker">ABOUT US</div>

            <h1 class="title">Empowering Brands with Creative &amp; Digital Excellence</h1>
            <div class="underline"></div>

            <p class="lead">
                We’re a creative agency focused on branding, UI/UX, and digital storytelling.
                From concept to execution, we design experiences that connect and inspire. Our team crafts
                solutions that are both visually stunning and performance-driven.
            </p>

            <div class="features">
                <div class="feature"><span style="width: 20px;"><img src="{{asset('/icons/award.svg')}}" alt="award"></span> <span>Design Awards</span></div>
                <div class="feature"><span style="width: 20px;"><img src="{{asset('/icons/user.svg')}}" alt="team"></span> <span>Creative Team</span></div>
                <div class="feature"><span style="width: 20px;"><img src="{{asset('/icons/bolt.svg')}}" alt="bolt"></span> <span>Fast Delivery</span></div>
                <div class="feature"><span style="width: 20px;"><img src="{{asset('/icons/price.svg')}}" alt="price"></span> <span>Transparent Pricing</span></div>
            </div>

            <div class="call-box">
                <div class="call-icon"><img src="{{asset('/icons/phone.svg')}}" alt="price"></div>
                <div>
                    <small>Call Us to Start Your Project</small>
                    <div class="phone">+92 300 1234567</div>
                </div>
            </div>

            <a href="#" class="btn">Get a Quote</a>

        </div>

        <!-- RIGHT COLUMN -->
        <div style="width:100%">
            <img src="{{asset('/images/about-photo.png')}}" alt="Team Working" class="about-photo">
        </div>

    </section>
</main>
<footer>Team Members</footer>
</body>
</html>
