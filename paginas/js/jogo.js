document.addEventListener('DOMContentLoaded', function() {
        var botao = document.getElementById('botao');
        var entrada = document.getElementById('inputusuario');
        var palavraescrita = document.getElementById('palavra');
        var tempoRestante = document.getElementById('tempoRestanteValor');
        var score = 0;
        var tempodisponivel = 30;
        let comecou = false;

        function iniciarjogo() {
            if (!comecou) {
                comecou = true;
                tempodisponivel = 30;
                score = 0;
                atualizarpontuacao();
                atualizartempo();
                exibirPalavraAleatoria();
                const temporestante = setInterval(() => {
                    tempodisponivel--;
                    atualizartempo();
                    if (tempodisponivel === 0) {
                        clearInterval(temporestante);
                        fimdejogo();
                    }
                }, 1000);
            }
            entrada.addEventListener('input', verificarDigitacao);
        }

        function atualizarpontuacao() {
            score.textContent = score;
            tempodisponivel.textContent = tempodisponivel;
        }

        function atualizartempo() {
            tempoRestante.textContent = tempodisponivel;
        }

        function exibirPalavraAleatoria() {
            const palavras = ['patinho', 'lerolero', 'paralelepipedo', 'dinossauro', 'contexto', 'hipismo', 'patifaria', 'foca', 'cachorrinho', 'obsidiana', 'microchip', 'crocodilo', 'aramaico', 'chaleira', 'lontra'];
            const indice = Math.floor(Math.random() * palavras.length);
            const palavra = palavras[indice];
            palavraescrita.textContent = palavra;
        }

        function verificarDigitacao() {
            const palavraDigitada = entrada.value.trim().toLowerCase();
            const palavraAtual = palavraescrita.textContent.toLowerCase();

            if (palavraDigitada === palavraAtual) {
                score++;
                entrada.value = '';
                exibirPalavraAleatoria();
            }
        }

        function fimdejogo() {
            comecou = false;
            palavraescrita.style.display = "none";
            alert("acabou! sua pontuação final é: " + score);
        }

        function reiniciarJogo() {
            tempodisponivel = 30;
            score = 0;
            tempoRestante.textContent = tempodisponivel;
            exibirPalavraAleatoria();
        }
        botao.addEventListener("click", iniciarjogo);
    });     
  
