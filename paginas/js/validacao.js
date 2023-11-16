  (function(){
    $("#form_cadastro").on("submit",function(event){
      nome = $("input[name='form_cadastro_nome']");
  
      if(nome.val() == "" || nome.val() == null)
      {
        ("#erro_nome").html("Obrigatorio preencher campo nome");
        event.preventDefault();

        return(false);
      }
  
      return(true);
    });
  });

  (function(){
    $("#form_cadastro").on("submit",function(event){
      email = $("input[name='form_cadastro_email']");
  
      if(email.val() == "" || email.val() == null)
      {
        ("#erro_email").html("Obrigatorio preencher campo e-mail");
        event.preventDefault();

        return(false);
      }
  
      return(true);
    });
  });

  (function(){
    $("#form_cadastro").on("submit",function(event){
      senha = $("input[name='form_cadastro_senha']");
  
      if(senha.val() == "" || senha.val() == null)
      {
        ("#erro_senha").html("Obrigatorio preencher campo senha");
        event.preventDefault();

        return(false);
      }
  
      return(true);
    });
  });

  (function(){
    $("#form_login").on("submit",function(event){
      usuario = $("input[name='form_login_usuario']");
  
      if(usuario.val() == "" || usuario.val() == null)
      {
        ("#erro_usuario").html("Obrigatorio preencher campo usuario");
        event.preventDefault();

        return(false);
      }
  
      return(true);
    });
  });

  (function(){
    $("#form_cadastro").on("submit",function(event){
      senha = $("input[name='form_login_senha']");
  
      if(senha.val() == "" || senha.val() == null)
      {
        ("#erro_senha").html("Obrigatorio preencher campo senha");
        event.preventDefault();

        return(false);
      }
  
      return(true);
    });
  });

  console.log("Erro Nome: ", "<?php echo $erro_nome; ?>");
  console.log("Erro Email: ", "<?php echo $erro_email; ?>");
  console.log("Erro Senha: ", "<?php echo $erro_senha; ?>");
  console.log("Erro Usuário: ", "<?php echo $erro_usuario; ?>");
  console.log("Erro Senha: ", "<?php echo $erro_login_senha; ?>");


