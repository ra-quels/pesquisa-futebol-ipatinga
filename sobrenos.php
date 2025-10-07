<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre nós</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/sobrenos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<!--    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> -->
    <link rel="preconnect" href="https://fonts.googleapis.com"> 
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cabin:ital,wght@0,400..700;1,400..700&family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>

</head>
<body>
<?php include_once 'header.php'; ?>
<section class="docentes" >
    <h2 class="section-title">Orientadoras</h2>
        <div class="card">
            <ul class="card-list">
                <li class="card-item">
                    <a href="#" class="card-link">
                        <img src="assets/img/perfil.webp" alt="Card Image" class="card-image">
                        <p class="badge">Júlia Junqueira Ribeiro</p>
                        <h2 class="card-title">
                            <ul>
                                <li>Professora da disciplina de História CEFET-MG - Campus Timóteo</li>
                            </ul>                        
                        </h2>
                    </a>
                </li>
                <li class="card-item">
                    <a href="#" class="card-link">
                        <img src="assets/img/foto-luiza.jpeg" alt="Card Image" class="card-image">
                        <p class="badge">Luiza Aguiar dos Anjos</p>
                        <h2 class="card-title">
                            <ul>
                                <li>Professora da disciplina de Educação Física CEFET-MG - Campus Timóteo</li>
                            </ul>                        
                        </h2>
                    </a>
                </li>
            </ul>
        </div>
</section>
<section class="discentes" >
<h2 class="section-title">Bolsistas <h2>
    <div class="container swiper">
        <div class="card-wrapper">
            <ul class="card-list swiper-wrapper">
                <li class="card-item swiper-slide">
                    <a href="#" class="card-link">
                        <img src="assets/img/foto-analaura.jpeg" alt="Card Image" class="card-image">
                        <p class="badge">Ana Laura Valeriano de Paula</p>
                        <h2 class="card-title">
                            <ul>
                                <li>Foi bolsista do projeto no perído 2022-2024;</li>
                                <li>Egresso no curso técnico em Química do CEFET-MG - Campus Timóteo;</li>
                                <li>Atualmente graduada em Direito na UFMG;</li>
                            </ul>                        
                        </h2>
                    </a>
                </li>
                <li class="card-item swiper-slide">
                    <a href="#" class="card-link">
                        <img src="assets/img/foto-jesus.jpeg" alt="Card Image" class="card-image">
                        <p class="badge">Jésus Matozinhos da Silva Júnior</p>
                        <h2 class="card-title">
                            <ul>
                                <li>Foi bolsista do projeto no perído 2022-2023;</li>
                                <li>Egresso no curso técnico em Desenvolvimento de Sistemas do CEFET-MG - Campus Timóteo;</li>
                                <li>Atualmente graduado em Engenharia de Software na Unileste;</li>
                            </ul>                        
                        </h2>
                    </a>
                </li>
                <li class="card-item swiper-slide">
                    <a href="#" class="card-link">
                        <img src="assets/img/foto-lara.jpeg" alt="Card Image" class="card-image">
                        <p class="badge">Lara Gomes Polese</p>
                        <h2 class="card-title">
                            <ul>
                                <li>Foi bolsista do projeto no perído 2024-2025;</li>
                                <li>Aluna do curso técnico em Desenvolvimento de Sistemas do CEFET-MG - Campus Timóteo;</li>
                            </ul>                        
                        </h2>
                    </a>
                </li>
                <li class="card-item swiper-slide">
                    <a href="#" class="card-link">
                        <img src="assets/img/foto-mariapaula.jpeg" alt="Card Image" class="card-image">
                        <p class="badge">Maria Paula Miranda S. M. Gasparini</p>
                        <h2 class="card-title">
                            <ul>
                                <li>Foi bolsista do projeto no perído 2022-2023;</li>
                                <li>Egresso no curso técnico em Desenvolvimento de Sistemas do CEFET-MG - Campus Timóteo;</li>
                                <li>Atualmente graduada em Ciências da Computação na UFOP;</li>
                            </ul>
                        </h2>
                    </a>
                </li>
                <li class="card-item swiper-slide">
                    <a href="#" class="card-link">
                        <img src="assets/img/perfil.webp" alt="Card Image" class="card-image">
                        <p class="badge">Raquel Pinto Silva</p>
                        <h2 class="card-title">
                            <ul>
                                <li>Foi bolsista do projeto no perído 2023-2024;</li>
                                <li>Foi bolsista do projeto no perído 2024-2025;</li>
                                <li>Egresso no curso técnico em Desenvolvimento de Sistemas do CEFET-MG - Campus Timóteo;</li>
                                <li>Atualmente graduada em Ciências da Computação na UFMG;</li>
                            </ul>                        
                        </h2>
                    </a>
                </li>
            </ul>

            <div class="swiper-pagination"></div>
            <div class="swiper-slide-button swiper-button-prev"></div>
            <div class="swiper-slide-button swiper-button-next"></div>
        </div>
    </div>
</section>

    <?php  include_once 'footer.php' ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.0.0/js/dataTables.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="assets/js/slider.js"></script>
</body>
</html>