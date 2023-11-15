let formLogin = document.getElementById("form-login");
let alerta = document.getElementById("msg-erro-login");

formLogin.addEventListener("submit", async (e) => {
    e.preventDefault();

    if(document.getElementById("email").value === ""){
        alerta.innerHTML = "<div class='alert alert-danger' role='alert'>Necessário inserir nome de usuário ou e-mail!</div>";
    } else if(document.getElementById("senha").value === ""){
        alerta.innerHTML = "<div class='alert alert-danger' role='alert'>Necessário inserir senha!</div>";
    } else{
        let dadosForm = new FormData(formLogin);

        let dados = await fetch("validar.php", {
            method: "POST",
            body: dadosForm
        });
    }
})