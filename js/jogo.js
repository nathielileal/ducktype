
      
       // var botao = document.getElementById('button');
       // botao.addEventListener ('click', comecar);
    
        
        document.addEventListener('DOMContentLoaded', function() {
            // Aguarda o DOM estar completamente carregado
        
            // Obtém a referência para o botão
            const startButton = document.getElementById('botao');
        
            // Adiciona um evento de clique ao botão
            startButton.addEventListener('click', function() {
                alert("Botãoclicado!");
        
                // Adicione sua lógica aqui para o que acontece quando o botão é clicado
            });
        });


        var tempodisponivel = 30;
        var score = 0;
        let comecou = false;

        function iniciarjogo() {
            if (!comecou) {
                comecou = true;
                tempodisponivel = 30;
                score = 0;
        
               
                atualizarpontuacao();
                atualizartempo();
        
                const temporestante = setInterval(() => {
                    tempodisponivel--;
                    atualizartempo();
                        if (tempodisponivel === 0) {
                            clearInterval(temporestante); 
                            fimdejogo();
                        }
                }, 1000)
            }
        }

        function atualizarpontuacao () {
            pontuacao.textContent = score;
        }
        
        
        function atualizartempo () {
            tempo.textContent = tempodisponivel;
        }
        
        function fimdejogo () {
            comecou = false;
                bolinha.style.display = "none";
                    alert("acabou! sua pontuação final é: " + score);
        }
        
        iniciar.addEventListener("click", iniciarjogo);














        