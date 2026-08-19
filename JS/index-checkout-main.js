/*POPUP DE CADASTRO abrir/fechar*/
const btnInteresse = document.getElementById("btnInteresse");
const modalCadastro = document.getElementById("modalCadastro");
const btnFechar = document.getElementById("btnFechar");

if(btnInteresse){
    btnInteresse.addEventListener("click", function() {
    modalCadastro.classList.add("ativo");
})

btnFechar.addEventListener("click", function() {
    modalCadastro.classList.remove("ativo")
})

modalCadastro.addEventListener("click", function(evento) {
    if (evento.target === modalCadastro){
        modalCadastro.classList.remove("ativo");
    }
});
}

/*VALIDAÇÃO*/
const formCadastro = document.getElementById("formCadastro");
const nome = document.getElementById("nome");
const email = document.getElementById("email");
const whatsapp = document.getElementById("whatsapp");
const senha = document.getElementById("senha");
const confirmarSenha = document.getElementById("confirmarSenha");
const mensagemErro = document.getElementById("mensagemErro");

if(formCadastro){
    formCadastro.addEventListener("submit", function(evento){
    evento.preventDefault();
    mensagemErro.textContent = "";

    //Verifica nome
    if(nome.value.trim() === ""){
        mensagemErro.textContent = "Digite seu nome";
        return
    }

    //Verifica email
    if(email.value.trim() === ""){
        mensagemErro.textContent = "Digite seu email";
        return
    }

    //Verifica whatsapp
    if(whatsapp.value.trim() === ""){
        mensagemErro.textContent = "Digite seu número do Whatsapp";
        return
    }
    const numeroWhatsApp = whatsapp.value.replace(/\D/g, "");
    if(numeroWhatsApp.length !== 11) {
        mensagemErro.textContent = "Digite um número de Whatsapp válido.";
        return
    }

    //Verifica senha
    if(senha.value.length < 6){
        mensagemErro.textContent = "A senha deve ter pelo menos 6 caracteres";
        return
    }

    //Confirmar senha
    if(senha.value !== confirmarSenha.value){
        mensagemErro.textContent = "As senhas não são iguais.";
        return
    }

    //Finalização
    window.location.href = "checkout.html"
});

}


/*PAGAMENTO*/
const formPagamento = document.getElementById("formPagamento");
const metodos = document.querySelectorAll(".metodo");
const pagamentoPix = document.querySelector(".pagamento-pix");
const pagamentoCartao = document.querySelector(".pagamento-cartao");
const pagamentoBoleto = document.querySelector(".pagamento-boleto");

if(formPagamento){

    metodos.forEach(function(metodo){
        metodo.addEventListener("click", function(){
            //remove a bolinha de todos
            metodos.forEach(function(item){
                item.classList.remove("ativo");
            });
            //adiciona a bolinha no clicado
            metodo.classList.add("ativo");

            const escolha = metodo.dataset.metodo;
            
            //esconde as opções
            pagamentoPix.style.display = "none";
            pagamentoCartao.style.display = "none";
            pagamentoBoleto.style.display = "none";

            //mostra o que foi escolhido
            if(escolha === "pix"){
                pagamentoPix.style.display = "block";
            }
            if(escolha === "cartao"){
                pagamentoCartao.style.display = "block";
            }
            if(escolha === "boleto"){
                pagamentoBoleto.style.display = "block";
            }
        });
    });
}