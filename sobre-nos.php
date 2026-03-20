<?php
include_once __DIR__ . '/config.php';

$titulo = 'Sobre Nós - Imper Serviços';
$descricao = 'A Imper Serviços é líder em soluções de impermeabilização, protegendo superfícies contra infiltrações e umidade.';

include_once './includes/header.php'; ?>

    <!-- page title area start -->
    <div class="breadcrumb__area theme-bg-1 p-relative" data-background="assets/imgs/bg/page-title-1.jpg">
        <div class="yellow-shape" data-background="assets/imgs/shapes/shape-12.png"></div>
        <div class="custom-container">
            <div class="row justify-content-center">
                <div class="col-xxl-12">
                    <div class="breadcrumb__wrapper p-relative">
                        <div class="breadcrumb__menu">
                            <nav>
                                <ul>
                                    <li><span><a href="<?php echo BASE_URL; ?>">Home</a></span></li>
                                    <li><span>Sobre Nós</span></li>
                                </ul>
                            </nav>
                        </div>
                        <h2 class="breadcrumb__title">Sobre Nós</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page title area end -->

    <!-- about page area start -->
    <section class="about-us-page section-space">
       <div class="custom-container">
          <div class="row">
             <div class="col-lg-6 col-md-12">
                <div class="about-us-content-area two">
                   <div class="title-box mb-15 wow fadeInRight" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInRight;">
                      <span class="section-sub-title">Sobre Nós</span>
                      <h3 class="section-title mt-10">Imper Serviços</h3>
                   </div>
                   <p class="about-us-2-text">Oferecemos serviços de consultoria, projetos, impermeabilização e testes de estanqueidade eletrostática com excelência.</p>
                   <p>Desde que foi fundada o foco da Imper Serviços está voltado para a superação de tudo o que é esperado quando se pensa em impermeabilização e consultoria. Diversas edificações já contaram com a nossa especialidade seja em impermeabilizar ou na execução do teste eletrostático.</p>
                   <p>Consciente das responsabilidades para com os clientes, sempre se preocupou com a qualidade, entendendo que ela não se faz apenas com materiais de construção selecionados, com técnicas atualizadas e profissionais competentes para a execução de cada obra, mas também com o
                     atendimento preciso e profissional, cumprindo rigorosamente os prazos, obtendo transparência nas ações, com comportamento ético e respeito aos clientes. Somando tudo, o resultado é simples: produtos confiáveis e clientes satisfeitos.</p>

                </div>
             </div>
             <div class="col-lg-6 col-md-12">
                <figure class="w-img text-end">
                   <img class="image-1" src="assets/imgs/sobre-nos/about-page-2.png" alt="">
                </figure>
             </div>
          </div>
       </div>
    </section>
    <!-- about page area end -->

    <section class="team-details-page section-space-medium-bottom">
        <div class="custom-container">
            <div class="team-member-info">
                <div class="row">
                    <div class="col-md-3 mb-50">
                        <div class="team-member-info-image-area p-relative">
                            <figure class="w-img">
                                <img src="assets/imgs/sobre-nos/sobre.jpg" alt="">
                            </figure>
                        </div>
                    </div>
                    <div class="col-md-9 pl-20">
                        <h5 class="">Wellington Novaes</h5>
                        <h6 class="mb-25 mt-20 designation">Engenherio Civil</h6>
                        <hr>

                        <div class="team-member-info-details">
                            <div class="edu-info mb-10 mt-30">
                                <h6>Bacharel em Engenharia Cívl</h6>
                                <span>2012 - 2016</span>
                            </div>
                            <p>Bacharelado em Engenharia Civil pela Faculdade</p>

                            <div class="edu-info mb-10 mt-30">
                                <h6>Bsc - Civil</h6>
                                <span>2016 - 2020 </span>
                            </div>
                            <p>Curso de impermeabilização </p>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Service provider area start -->
    <section class="service-provider-section p-relative">
       <div class="service-provider-container p-relative pt-90 pb-130 fix">
          <div class="bg-image-1" data-background="assets/imgs/bg/feaures-bg-1.jpg"></div>
          <div class="shape-1" data-background="assets/imgs/shapes/shape-3.png"></div>
          <div class="custom-container">
             <div class="row">
                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12">
                   <div class="service-provider-content p-relative">
                      <div class="title-box mb-30 wow fadeInLeft" data-wow-delay=".5s">
                         <span class="section-sub-title">Compromisso e Qualidade</span>
                         <h3 class="section-title mt-10 mb-25">Nosso compromisso é garantir o sucesso de seus projetos</h3>
                         <p>Escolha a Imper Serviços para proteger seus ativos e investir em soluções duradouras de impermeabilização.</p>
                      </div>
                      <div class="counter-area">
                         <div class="counter-box">
                            <div class="icon-box">
                               <i class="icon-left-angle"></i>
                            </div>
                            <h2><span class="counter">100</span>+</h2>
                            <h5>Projetos concluídos</h5>
                         </div>
                         <div class="counter-box">
                            <div class="icon-box">
                               <i class="icon-left-angle"></i>
                            </div>
                            <h2><span class="counter">5</span>+</h2>
                            <h5>Anos de experiência</h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12">
                   <div class="service-provider-image-area">
                      <div class="image-1" style="mask-image:url(assets/imgs/shapes/shape-5.png); -webkit-mask-image: url(assets/imgs/shapes/shape-5.png);">
                         <img src="assets/imgs/sobre-nos/service-provider-1.png" alt="">
                      </div>
                   </div>
                </div>
             </div>
          </div>
       </div>
    </section>
    <!-- Service provider area end -->

    <section class="text-slider-section fix section-space-top">
       <div class="container-fluid">
          <div class="text-slider-box-1">
             <div class="slide-box one">
                <h1>*Consultoria</h1>
             </div>
             <div class="slide-box one">
                <h1>*Projetos</h1>
             </div>
             <div class="slide-box one">
                <h1>*Consultoria</h1>
             </div>
          </div>
       </div>
    </section>

    <section class="text-slider-section fix section-space-bottom">
       <div class="container-fluid">
          <div class="text-slider-box-2">
             <div class="slide-box two">
                 <h1>*Impermeabilização</h1>
             </div>
             <div class="slide-box two">
                 <h1>*Eletrostática</h1>
             </div>
             <div class="slide-box two">
                 <h1>*Imper</h1>
             </div>
          </div>
       </div>
    </section>



<?php include_once 'includes/footer.php' ?>