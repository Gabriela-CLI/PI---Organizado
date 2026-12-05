<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RNeves Personal Cleaner - Início</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body>

<?php
include __DIR__ . '/../includes/menu.php';
?>


    <!-- CONTEÚDO PRINCIPAL -->
    <main class="conteudo_principal">

        <!-- CABEÇALHO SUPERIOR -->
        <header class="cabecalho_superior">
            <form action="curso.php" method="GET" class="barra_pesquisa">
                <input
                    type="text"
                    name="busca"
                    placeholder="Pesquisar cursos, materiais..."
                    class="campo_pesquisa">

                <button type="submit" class="btn_pesquisar" aria-label="Pesquisar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>


            <div class="acoes_usuario">
                <a href="notificacao.php" class="link_icone" title="Notificações"> 
                    <i class="fa-regular fa-bell"></i>
                </a>
                <a href="perfil.html" class="link_icone" title="Configurações">
                    <i class="fa-solid fa-gear"></i>
                </a>
                <img src="../FOTOS/Foto de perfil 1.2.jpg" alt="Foto do Usuário">
                <span class="nome_usuario">Olá, Nome do Usuário</span>
            </div>
        </header>

        <!-- BOAS VINDAS -->
        <section class="secao_boas_vindas">
            <h1 class="titulo_boas_vindas">Olá, Nome do Usuário</h1>
            <p class="subtitulo_boas_vindas">Que bom ter você aqui novamente!</p>
        </section>

        <!-- BANNER -->
        <section class="secao_banner">
            <img src="../FOTOS/foto perfil.webp" alt="Banner da plataforma" class="img_banner">
        </section>

        <a href="curso.php" class="btn_explorar">
            Explorar Cursos
        </a>

        <!-- ATALHOS -->
        <section class="secao_atalhos">

            <div class="shortcut-card">
                <img src="../FOTOS/Icone Me Curs.png" alt="">
                <div>
                    <a href="meuscursos.html">
                        <h4>Meus Cursos</h4>
                        <p>Continue de onde parou</p>
                    </a>
                </div>
            </div>

            <div class="shortcut-card">
                <img src="../FOTOS/Icone Mat de Apo.png" alt="">
                <div>
                    <a href="matApoio.html">
                        <h4>Material de Apoio</h4> 
                        <p>Acesse materiais exclusivos</p>
                    </a>
                </div>
            </div>

            <div class="shortcut-card">
                <img src="../FOTOS/Icone Depm.png" alt="">
                <div>
                    <a href="depoimentos.html">
                        <h4>Depoimentos</h4>
                        <p>Veja histórias de quem já transformou</p>
                    </a>
                </div>
            </div>

            <div class="shortcut-card">
                <img src="../FOTOS/Icone FAQ.png" alt="">
                <div>
                    <a href="#">
                        <h4>FAQ</h4>
                        <p>Tire suas dúvidas rapidamente</p>
                    </a>
                </div>
            </div>
        </section>

        <!-- CURSOS -->
        <section class="courses">

            <h2>Meus Cursos</h2>
            <div class="course-list">
                <!-- CARD -->
                <div class="course-card">
                    <div class="course-image">
                        <img src="../FOTOS/Curso LIMPP 1.2.png" alt="">
                        <span>Em Andamento</span>
                        <strong>X%</strong>
                    </div>

                    <div class="course-content">
                        <h3>Limpeza Profissional</h3>
                        <p>Módulo X de X - Boas práticas de limpeza</p>
                        <div class="progress">
                            <div class="bar"></div>
                        </div>
                    </div>
                </div>

                <!-- CARD -->
                <div class="course-card">
                    <div class="course-image">
                        <img src="../FOTOS/Curso ECO 2.jpg" alt="">
                        <span>Em Andamento</span>
                        <strong>X%</strong>
                    </div>

                    <div class="course-content">
                        <h3>Economia</h3>
                        <p>Módulo X de X - Boas práticas de limpeza</p>
                        <div class="progress">
                            <div class="bar"></div>
                        </div>
                    </div>
                </div>

                <!-- CARD -->
                <div class="course-card">
                    <div class="course-image">
                        <img src="../FOTOS/Curso SOCM 1.jpg" alt="">
                        <span>Em Andamento</span>
                        <strong>X%</strong>
                    </div>

                    <div class="course-content">
                        <h3>Social Mídia</h3>
                        <p>Módulo X de X - Boas práticas de limpeza</p>
                        <div class="progress">
                            <div class="bar"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <footer class="footer">
            <div class="footer-container">
        <!-- Logo -->

        <div class="footer-column">
            <img src="../FOTOS/Logo colorido (2).png" alt="Logo RNeves" class="footer-logo">
            <p>
                Plataforma de cursos desenvolvida para capacitar profissionais da limpeza,
                oferecendo conteúdos práticos, materiais exclusivos e certificados.
            </p>
        </div>

        <!-- Links -->
        <div class="footer-column">
            <h3>Links</h3>
            <ul>
                <li><a href="./paginainicial.html">Início</a></li>
                <li><a href="./curso.html">Cursos</a></li>
                <li><a href="./matApoio.html">Material de Apoio</a></li>
                <li><a href="./Centificado.html">Certificados</a></li>
                <li><a href="#">Suporte</a></li>
            </ul>
        </div>

        <!-- Contato -->
        <div class="footer-column">
            <h3>Contato</h3>
            <p><i class="fa-solid fa-envelope"></i> contato@rneves.com</p>
            <p><i class="fa-brands fa-whatsapp"></i> (13) 99999-9999</p>
            <p><i class="fa-solid fa-location-dot"></i> Santos - SP</p>
        </div>

        <!-- Redes -->
        <div class="footer-column">
            <h3>Redes Sociais</h3>
            <div class="social-icons">
                <a href="https://www.instagram.com/rneves_clean/"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        © 2026 RNeves Personal Cleaner • Todos os direitos reservados.
    </div>
</footer>
    </main>
</body>
</html>