@extends('master')

@section('content')

 <!--section 1-->
<div class="home3-feature-product-area home3 position-relative over-hidden  mb170 " id="heros">
    <!--desktop-->
    <div class="home3-feature-product-bg bg-cover bg-no-repeat pb-100 d-none d-sm-block" data-background="images/home.png" style="background-image: url(&quot;images/home.png&quot;);">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="home3-feature-product-left-content pt-175">
                        <div class="title">
                            <h4 class="f-700 mb-30">Votre agence de communication 360° pour booster votre visibilité</h4>
                            <p class="pb-10">
                            Depuis plus de 15 ans, Adweb accompagne les marques dans leur stratégie de communication. Notre force : une approche 360°, du conseil à l’exécution, en passant par la création de contenu, la production, le digital, l’événementiel et les médias.
                            </p>
                        </div><!-- /title -->
                        <div class="my-btn mt-47">
                            <a href="#" class="btn theme-gris-bg text-capitalize f-18 f-700">Consultez nous</a>
                        </div><!-- /my-btn -->
                    </div><!-- /home3-feature-product-left-content -->
                </div><!-- /col -->
                <div class="col-xl-6 col-lg-6 col-md-10 col-sm-10 col-12">
                    <div class="home3-feature-product-img-wrapper-margin" >
                        <div style="width:211px;height:432px; margin: 0 auto;">
                            @include('particals.sld')
                        </div>
                        
                    
                    </div><!-- /home3-feature-product-img-wrapper -->
                </div><!-- /col -->
            </div><!-- /row -->
        </div><!-- /container -->
    </div><!-- /home3-feature-product-bg -->
    <!-- end desktop-->
     <!--mobile-->
    <div class=" bg-cover bg-no-repeat pb-100 d-block d-sm-none">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-xl-6 col-lg-6 col-md-10 col-sm-10 col-12">
                    <div class="home3-feature-product-img-wrapper-margin">
                        @include('particals.sld')

                    </div>
                </div><!-- /col -->
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="pt-10">
                        <div class="title">
                            <h4 class="f-700 mb-30">Votre agence de communication 360° pour booster votre visibilité</h4>
                            <p class="pb-10">
                                Depuis plus de 15 ans, Adweb accompagne les marques dans leur stratégie de communication. Notre force : une approche 360°, du conseil à l’exécution, en passant par la création de contenu, la production, le digital, l’événementiel et les médias.
                            </p>
                        </div><!-- /title -->
                        <div class="my-btn">
                            <a href="#" class="btn theme-gris-bg text-capitalize f-18 f-700">Consultez nous </a>
                        </div><!-- /my-btn -->
                    </div><!-- /home3-feature-product-left-content -->
                </div><!-- /col -->
            </div><!-- /row -->
        </div><!-- /container -->
    </div><!-- /home3-feature-product-bg -->
</div>
    <!-- end mobile-->

<!--/ section 1-->
<!--section 2-->
<div class="about-area" id="agence">
    <div class="home3-about-bg bg-no-repeat pt-125 pb-170" data-background="images/bg/home3-about-bg.png" style="background-image: url(&quot;images/bg/home3-about-bg.png&quot;);">
        <div class="container">
            <div class="row align-items-center pt-90">
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="about-left-content mb-50 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2000">
                        <div class="title">
                            <h3 class="theme-color f-700 mb-30">BEYONG LIMITS</h3>
                            <p class="pb-10 text-justif">
                              Notre signature n’est pas qu’un slogan : c’est un état d’esprit. C’est notre manière de travailler au quotidien, d’innover en communication, de nous dépasser et d’aller toujours plus loin pour nos clients… et pour nos équipes. Nous croyons que le dépassement de soi naît dans un environnement qui valorise l’audace, la créativité et la solidarité. 
                              Ici, nous ne nous contentons pas de faire “notre job” : nous sommes encouragés à repousser nos propres limites, à transformer les idées en actions concrètes et à avoir un vrai impact.
                            </p>
                        </div>
                        <div class="my-btn mt-47">
                            <a href="/carriere" class="btn theme-gris-bg d-none d-sm-block w-50">Réjoingnez notre équipe </a>
                        </div><!-- /my-btn -->
                    </div><!-- /about-left-content -->
                </div><!-- /col -->
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="home3-about-img-wrapper-margin mb-10 d-flex justify-content-end aos-init" data-aos="fade-up" data-aos-duration="2000">
                        <div class="home3-about-img bg-transparent tilt position-relative z-index11" style="will-change: transform; transform: perspective(1500px) rotateX(0deg) rotateY(0deg);">

                                        <video width="50%" height="auto" controls style=" border-radius: 25px 25px 0px 0px; margin-left: 10px;">
                                        <source src="images/adweb.mp4" type="video/mp4">
                                        Your browser does not support the video tag.
                                        </video>
                            </div>
                        </div><!-- /about-img -->
                    </div><!-- /home3-about-img-wrapper -->
                </div><!-- /col -->
            </div><!-- /row -->
        </div><!-- /container -->
    </div><!-- /home3-about-bg -->
</div>
<!-- /section 2-->


<!--section 3-->
<div class="container" id="exper">
    <div class="">
        <h4 class=" f-700 mb-30 text-center">Nos expertises pour un accompagnement complet</h4>
        <p class="pb-10 text-center">
            Adweb met à votre disposition des solutions innovantes et adaptées à vos besoins. <br>
            Nos expertises couvrent tout l’univers de la communication moderne :
        </p>
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="card mb-3">
                    <div class="row g-0">

                        <div class="col-md-6">
                            <div class="card-body">
                                <h5 class="card-title">Stratégie & Conseil</h5>
                                <p class="fs-12 pt-180 text-left">Bâtir une vision forte et durable.</p>
                                <a href="#" class="card-link theme-color link-underline-light text-left">Voir plus <i class="fa-solid fa-arrow-right mr-2"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <img src="images/1.jpg" style="aspect-ratio: 1 / 1;" alt="" srcset="">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-sm-12">
                <div class="card mb-3">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <div class="card-body">
                                <h5 class="card-title">Influence & Social Media</h5>
                                <p class="fs-12 pt-180 text-left">Dynamiser votre présence en ligne.</p>
                                <a href="#" class="card-link theme-color link-underline-light text-left">Voir plus <i class="fa-solid fa-arrow-right mr-2"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <img src="images/2.jpg" style="aspect-ratio: 1 / 1;" alt="" srcset="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row my-2">
            <div class="col-md-6 col-sm-12">
                <div class="card mb-3">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <img src="images/3.jpg" style="aspect-ratio: 1 / 1;" alt="" srcset="">
                        </div>
                        <div class="col-md-6">
                            <div class="card-body">
                                <h5 class="card-title">Production audiovisuelle </h5>
                                <p class="fs-12 pt-150 text-left">Créer des contenus percutants.</p>
                                <a href="#" class="card-link theme-color link-underline-light text-left">Voir plus <i class="fa-solid fa-arrow-right mr-2"></i></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="card mb-3">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <img src="images/4.jpg" style="aspect-ratio: 1 / 1;" alt="" srcset="">
                        </div>
                        <div class="col-md-6">
                            <div class="card-body">
                                <h5 class="card-title">Événementiel & Activation </h5>
                                <p class="fs-12 pt-120 text-left">Marquer les esprits à travers des expériences uniques.</p>
                                <a href="#" class="card-link theme-color link-underline-light text-left">Voir plus <i class="fa-solid fa-arrow-right mr-2"></i></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="card mb-3">
                    <div class="row g-0">

                        <div class="col-md-6">
                            <div class="card-body">
                                <h5 class="card-title">Achat mèdia</h5>
                                <p class="fs-12 pt-180 text-left">Optimiser vos campagnes publicitaires.</p>
                                <a href="#" class="card-link theme-color link-underline-light text-left">Voir plus <i class="fa-solid fa-arrow-right mr-2"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <img src="images/5.jpg" style="aspect-ratio: 1 / 1;" alt="" srcset="">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-sm-12">
                <div class="card mb-3">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <div class="card-body">
                                <h5 class="card-title">Création graphique</h5>
                                <p class="fs-12 pt-150 text-left">Donner une identité visuelle impactante à votre marque.</p>
                                <a href="#" class="card-link theme-color link-underline-light text-left">Voir plus <i class="fa-solid fa-arrow-right mr-2"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <img src="images/6.jpg" style="aspect-ratio: 1 / 1;" alt="" srcset="">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- /section 3-->

<!-- section4-->
<div class="brand-area home3 brand-height over-hidden mb-5">
    <div class="container">
        <div class="row">
            <div class="col-xl-12  col-lg-12  col-md-12  col-sm-12 col-12">
                <div class="service-content mt-60">
                    <div class="title text-center">
                        <h4 class="f-700 mb-1 text-center">Nos références</h4>
                    </div><!-- /title -->
                </div><!-- /service-content -->
            </div><!-- /col -->
            <div class="row">
    <div class="logo-slider">
            <div class="logo-slide-track">
                <!-- Logos will be duplicated to create seamless loop -->
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/1.png" alt="Company A" class="logo-img">
                    </div>
                </div>
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/2.png" alt="Company B" class="logo-img">
                    </div>
                </div>
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/3.png" alt="Company C" class="logo-img">
                    </div>
                </div>
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/4.png" alt="Company D" class="logo-img">
                    </div>
                </div>
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/5.png" alt="Company E" class="logo-img">
                    </div>
                </div>
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/6.png" alt="Company F" class="logo-img">
                    </div>
                </div>
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/7.png" alt="Company G" class="logo-img">
                    </div>
                </div>
                  <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/8.png" alt="Company G" class="logo-img">
                    </div>
                </div>
                  <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/9.png" alt="Company G" class="logo-img">
                    </div>
                </div>
                <!-- Duplicated logos for seamless loop -->
                   <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/1.png" alt="Company A" class="logo-img">
                    </div>
                </div>
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/2.png" alt="Company B" class="logo-img">
                    </div>
                </div>
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/3.png" alt="Company C" class="logo-img">
                    </div>
                </div>
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/4.png" alt="Company D" class="logo-img">
                    </div>
                </div>
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/5.png" alt="Company E" class="logo-img">
                    </div>
                </div>
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/6.png" alt="Company F" class="logo-img">
                    </div>
                </div>
                <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/7.png" alt="Company G" class="logo-img">
                    </div>
                </div>
                  <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/8.png" alt="Company G" class="logo-img">
                    </div>
                </div>
                  <div class="logo-slide">
                    <div class="logo-inner">
                        <img src="images/client/9.png" alt="Company G" class="logo-img">
                    </div>
                </div>
            </div>
        </div>
        

            </div>
        </div><!-- /row -->
    </div><!-- /container -->
</div>
<!-- /section4-->

<!-- section5-->
<div class="brand-area home3 brand-height over-hidden mb-5" id="reali">
    <div class="container">
        <div class="row">
            <div class="col-xl-12  col-lg-12  col-md-12  col-sm-12 col-12">
                <div class="service-content mt-60">
                    <div class="title text-center">
                        <h3>Notre signature</h3>
                        <p class="pb-10 text-center">
                            Chez Adweb, chaque campagne est pensée pour être utile, visible et mémorable.
                            Notre mission est simple : générer un maximum d’impact en valorisant l’authenticité de votre marque.
                        </p>
                    </div><!-- /title -->
                </div><!-- /service-content -->
            </div><!-- /col -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-3 col-sm-6 col-6">
                        <div class="home3-single-project position-relative over-hidden mb-30 aos-init aos-animate" data-aos="fade-up"
                            data-aos-duration="1000">
                            <img class="w-100" src="images/project/1.png" alt="image">
                            <div class="project-content text-center position-absolute transition5 z-index11">
                                <span class="text-white d-inline-block" data-toggle="modal" data-target="#exampleModal-p4"><i class="fa-solid fa-plus"></i>
                                </span>
                            </div><!-- /project-content -->
                            <div class="project-over-content w-100 text-center position-absolute left-0 pl-40 pr-40 pb-30 pt-40 z-index11">

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-6">
                        <div class="home3-single-project position-relative over-hidden mb-30 aos-init aos-animate" data-aos="fade-up"
                            data-aos-duration="1000">
                            <img class="w-100" src="images/project/2.png" alt="image">
                            <div class="project-content text-center position-absolute transition5 z-index11">
                                <span class="text-white d-inline-block" data-toggle="modal" data-target="#exampleModal-p4">
                                    <i class="fa-solid fa-plus"></i>
                                </span>
                            </div><!-- /project-content -->
                            <div class="project-over-content w-100 text-center position-absolute left-0 pl-40 pr-40 pb-30 pt-40 z-index11">

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-6">
                        <div class="home3-single-project position-relative over-hidden mb-30 aos-init aos-animate" data-aos="fade-up"
                            data-aos-duration="1000">
                            <img class="w-100" src="images/project/3.png" alt="image">
                            <div class="project-content text-center position-absolute transition5 z-index11">
                                <span class="text-white d-inline-block" data-toggle="modal" data-target="#exampleModal-p4">
                                    <i class="fa-solid fa-plus"></i>
                                </span>
                            </div><!-- /project-content -->
                            <div class="project-over-content w-100 text-center position-absolute left-0 pl-40 pr-40 pb-30 pt-40 z-index11">

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-6">
                        <div class="home3-single-project position-relative over-hidden mb-30 aos-init aos-animate" data-aos="fade-up"
                            data-aos-duration="1000">
                            <img class="w-100" src="images/project/8.png" alt="image">
                            <div class="project-content text-center position-absolute transition5 z-index11">
                                <span class="text-white d-inline-block" data-toggle="modal" data-target="#exampleModal-p4"><i class="fa-solid fa-plus"></i>
                                </span>
                            </div><!-- /project-content -->
                            <div class="project-over-content w-100 text-center position-absolute left-0 pl-40 pr-40 pb-30 pt-40 z-index11">

                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-3 col-sm-6 col-6">
                        <div class="home3-single-project position-relative over-hidden mb-30 aos-init aos-animate" data-aos="fade-up"
                            data-aos-duration="1000">
                            <img class="w-100" src="images/project/4.png" alt="image">
                            <div class="project-content text-center position-absolute transition5 z-index11">
                                <span class="text-white d-inline-block" data-toggle="modal" data-target="#exampleModal-p4"><i class="fa-solid fa-plus"></i>
                                </span>
                            </div><!-- /project-content -->
                            <div class="project-over-content w-100 text-center position-absolute left-0 pl-40 pr-40 pb-30 pt-40 z-index11">

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-6">
                        <div class="home3-single-project position-relative over-hidden mb-30 aos-init aos-animate" data-aos="fade-up"
                            data-aos-duration="1000">
                            <img class="w-100" src="images/project/5.png" alt="image">
                            <div class="project-content text-center position-absolute transition5 z-index11">
                                <span class="text-white d-inline-block" data-toggle="modal" data-target="#exampleModal-p4">
                                    <i class="fa-solid fa-plus"></i>
                                </span>
                            </div><!-- /project-content -->
                            <div class="project-over-content w-100 text-center position-absolute left-0 pl-40 pr-40 pb-30 pt-40 z-index11">

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-6">
                        <div class="home3-single-project position-relative over-hidden mb-30 aos-init aos-animate" data-aos="fade-up"
                            data-aos-duration="1000">
                            <img class="w-100" src="images/project/6.png" alt="image">
                            <div class="project-content text-center position-absolute transition5 z-index11">
                                <span class="text-white d-inline-block" data-toggle="modal" data-target="#exampleModal-p4">
                                    <i class="fa-solid fa-plus"></i>
                                </span>
                            </div><!-- /project-content -->
                            <div class="project-over-content w-100 text-center position-absolute left-0 pl-40 pr-40 pb-30 pt-40 z-index11">

                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-6">
                        <div class="home3-single-project position-relative over-hidden mb-30 aos-init aos-animate" data-aos="fade-up"
                            data-aos-duration="1000">
                            <img class="w-100" src="images/project/7.png" alt="image">
                            <div class="project-content text-center position-absolute transition5 z-index11">
                                <span class="text-white d-inline-block" data-toggle="modal" data-target="#exampleModal-p4"><i class="fa-solid fa-plus"></i>
                                </span>
                            </div><!-- /project-content -->
                            <div class="project-over-content w-100 text-center position-absolute left-0 pl-40 pr-40 pb-30 pt-40 z-index11">

                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div><!-- /row -->
    </div><!-- /container -->
</div>
<!-- /section5-->

<!-- section6-->
<div class="brand-area home3 brand-height over-hidden mb-5" id="contact">
    <div class="container">
        <div class="row">
            <div class="col-xl-12  col-lg-12  col-md-12  col-sm-12 col-12">
                <div class="service-content mt-60">
                    <div class="title text-center">
                        <h3>Vous avez une idée?</h3>
                        <p class="pb-10 text-center">
                            Contactez-nous dès maintenant
                            Vous avez un projet, une idée ou un brief à challenger ?
                            L’équipe Adweb est prête à vous écouter et à vous accompagner dans chaque étape.
                        </p>
                    </div><!-- /title -->
                </div><!-- /service-content -->
            </div><!-- /col -->
            <div class="row text-left">
                    <div class="col-xl-6 col-lg-5 col-md-12  col-sm-12 col-12">
                        <div class="contact-wrapper pb-20">
                            <ul class="contact-info-content d-md-flex justify-content-between d-lg-block mt-50">
                                <li class="contact-location s-contact text-md-center text-lg-left mb-35 transition-3 d-lg-flex d-flex d-md-block">
                                    <div class="contact-icon d-inline-block text-center primary-bg mr-30">
                                        <span class="text-white d-inline-block">
                                            <img src="images/icon/placeholder-icon.png" alt="image">
                                        </span>
                                    </div><!-- /contact-icon -->
                                    <div class="contact-text">
                                       <a class="secondary-color2 primary-hover d-block mt-4" href="#"> Télécharger la présentation</a>
                                    </div>
                                </li><!-- /contact-location -->
                                <li class="contact-email s-contact text-md-center text-lg-left mb-35 transition-3 d-lg-flex d-flex d-md-block">
                                    <div class="contact-icon d-inline-block text-center primary-bg mr-30">
                                        <span class="text-white d-inline-block">
                                            <img src="images/icon/letter-icon.png" alt="image">
                                        </span>
                                    </div><!-- /contact-icon -->
                                    <div class="contact-text">
                                        <h4 class="f-700 mb-2 text-left">Email</h4>
                                        <p class="mb-0">
                                            <a class="secondary-color2 primary-hover d-block" href="#">contact@adweb.ma</a>
                                        </p>
                                    </div>
                                </li><!-- /contact-email -->
                                <li class="contact-phone s-contact text-md-center text-lg-left mb-40 transition-3 d-lg-flex d-flex d-md-block">
                                    <div class="contact-icon d-inline-block text-center primary-bg mr-30">
                                        <span class="text-white d-inline-block">
                                            <img src="images/icon/call-icon.png" alt="image">
                                        </span>
                                    </div><!-- /contact-icon -->
                                    <div class="contact-text">
                                        <h4 class="f-700 mb-2">Telephone</h4>
                                        <p class="mb-0">
                                            <a class="secondary-color2 primary-hover d-block" href="#">+212 520 773 717</a>
                                        </p>
                                    </div>
                                </li><!-- /contact-phone -->
                            </ul><!-- /contact-info-content -->
                        </div><!-- /contact-wrapper -->
                    </div><!-- /col -->
                    <div class="col-xl-6 col-lg-7 col-md-12  col-sm-12 col-12">
                        <div class="contact-wrapper">
                            <div class="contact-form">
                                <form action="php/mail.php" method="POST" id="contact-form">
                                    <div class="contact-info text-md-center text-lg-left pt-20">
                                        <div class="row">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-15 aos-init aos-animate" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="2000">
                                                <input class="name w-100 theme-border pl-20 pt-15 pb-15 pr-10 form-color border-radius5 primary-font-family" type="text" name="inputName" id="inputName" placeholder="Your Name *" required=""><!-- /name -->
                                            </div><!-- /col -->
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-15 aos-init aos-animate" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="2500">
                                                <input class="email w-100 theme-border pl-20 pt-15 pb-15 pr-10 form-color border-radius5 primary-font-family" type="email" name="inputEmail" id="inputEmail" placeholder="Your Email *" required=""><!-- /email -->
                                            </div><!-- /col -->
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-15 aos-init aos-animate" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="2000">
                                                <input class="phone w-100 theme-border pl-20 pt-15 pb-15 pr-10" type="text" name="inputPhone" id="inputPhone" placeholder="Your Phone" required=""><!-- /phone -->
                                            </div><!-- /col -->
                                        </div><!-- /row -->
                                        <div class="row ">
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-15 aos-init aos-animate" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="2000">
                                                <textarea class="massage w-100 primary-border pl-20 pt-20" name="inputMessage" id="inputMessage" placeholder="Your query *" required=""></textarea><!-- /textarea -->
                                            </div><!-- /col -->
                                        </div><!-- /row -->
                                        <div class="my-btn mt-20">
                                            <button class="btn theme-bg text-uppercase text-right f-18 f-700 aos-init aos-animate" type="submit" name="submit" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="2500">Envoyer un message</button>
                                        </div>
                                    </div>
                                </form>
                                <p class="form-message mt-20"></p>
                            </div><!-- /contact-form -->
                        </div><!-- /contact-wrapper -->
                    </div><!-- /col -->
                </div>
            </div>
    </div><!-- /container -->
</div>
<!-- /section6-->
@endsection('section')