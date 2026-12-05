<?php
$pagina_atual = basename($_SERVER['PHP_SELF']);
?>

<aside class="barra_lateral">

        <!-- LOGO -->
        <div class="area_logotipo">
            <img src="../FOTOS/Logo colorido (1).png" alt="Logo">
        </div>

        <!-- MENU -->
        <nav class="menu_navegacao">
            <a href="paginainicial.php" class="link_menu <?= ($pagina_atual == 'paginainicial.php') ? 'link_ativo' : '' ?>">
                <i class="fa-solid fa-house"></i>
                <span>Início</span>
            </a>

            <a href="portalaluno.php" class="link_menu <?= ($pagina_atual == 'portalaluno.php') ? 'link_ativo' : '' ?>">
                <i class="fa-solid fa-user"></i>
                <span>Área do Aluno</span>
            </a>


            <a href="meuscursos.php" class="link_menu <?=($pagina_atual == 'meuscursos.php') ? 'link_ativo' : '' ?>">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>Meus Cursos</span>
            </a>

            <a href="curso.php" class="link_menu <?= ($pagina_atual == 'curso.php') ? 'link_ativo' : '' ?>">
                <i class="fa-solid fa-folder-open"></i>
                <span>Cursos</span>
            </a>

            <a href="matapoio.php" class="link_menu <?= ($pagina_atual == 'matapoio.php') ? 'link_ativo' : '' ?>">
                <i class="fa-solid fa-file-lines"></i>
                <span>Material de Apoio</span>
            </a>

            <a href="#" class="link_menu <?= ($pagina_atual == '#') ? 'link_ativo' : '' ?>">
                <i class="fa-solid fa-headset"></i>
                <span>Suporte</span>
            </a>

        </nav>

        <!-- BOX SUPORTE -->
        <div class="caixa_suporte">
            <h4 class="titulo_suporte">
                Precisa de ajuda?
            </h4>
            <p class="texto_suporte">
                Fale conosco pelo WhatsApp
            </p>

            <a href="#" target="_blank" rel="noopener noreferrer" class="btn_whatsapp">
                <i class="fa-brands fa-whatsapp"></i>
                Falar no WhatsApp
            </a>
        </div>
    </aside>