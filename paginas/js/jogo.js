document.addEventListener('DOMContentLoaded', function() {
        var botao = document.getElementById('botao');
        var entrada = document.getElementById('inputusuario');
        var palavraescrita = document.getElementById('palavra');
        var tempoRestante = document.getElementById('tempoRestanteValor');
        var scoreSpan = document.getElementById('score');
        score = 0;
        var tempodisponivel = 30;
        let comecou = false;

        function iniciarjogo() {
            if (!comecou) {
                comecou = true;
                tempodisponivel = 30;
                score = 0;
                entrada.style.display = "block";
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
            scoreSpan.textContent = score;
            tempoRestante.textContent = tempodisponivel;
        }


        function atualizartempo() {
            tempoRestante.textContent = tempodisponivel;
        }

        function atualizarScore(novoScore) {
            score = novoScore;
            scoreSpan.textContent = score;
        }

        function exibirPalavraAleatoria() {
            const palavras = ['patinho', 'lerolero', 'laranja', 'contexto', 'hipismo', 'patifaria', 'foca', 'teclado', 'canela', 'pato','bico','pena', 'obsidiana', 'microchip', 'crocodilo', 'aramaico', 'chaleira', 'lontra','quadro','circo','estojo','livro','novembro','pirilampo','vagalume','tecla','exceto','festinha'];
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
                atualizarpontuacao();
            }
        }

        function fimdejogo() {
            comecou = false;
            palavraescrita.style.display = "none";
            entrada.style.display = "none";
            sendInfoPhp();
        }
        
        async function sendInfoPhp() {
            let pontuacao = score;
            const dados = await fetch("retorno.php",{
                method: "POST",
                body: {pontuacao, email:"lala@lala"}
            })
        }



        function reiniciarJogo() {
            tempodisponivel = 30;
            score = 0;
            tempoRestante.textContent = tempodisponivel;
            exibirPalavraAleatoria();
        }
        botao.addEventListener("click", iniciarjogo);
    });     
  
