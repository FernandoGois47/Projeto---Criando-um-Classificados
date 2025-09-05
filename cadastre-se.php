<?php require'pages/header.php'?>


<div class="container">
    <h1>Cadastre-se</h1>

<?php require'classes/usuarios.class.php';

$u = new Usuarios();
if(isset($_POST['nome']) && !empty($_POST['nome'])){
    $nome = addslashes($_POST['nome']);
    $email = addslashes($_POST['email']);
    $senha = ($_POST['senha']);
    $telefone = addslashes($_POST['telefone']);

    if(!empty($nome) && !empty($email) && !empty($senha)){
        $u->cadastrar($nome, $email, $senha, $telefone);
    }else{
        
    }

    


}

?>


    <form action="" method="POST">
        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" placeholder="Nome completo" id="nome" class="form-control">
        </div>
        <div class="form-group">
            <label for="email">E-mail:</label>
            <input type="email" name="email" placeholder="E-mail" id="email" class="form-control">
        </div>
        <div class="form-group">            
            <label for="senha">Senha:</label>
            <input type="password" name="senha" placeholder="Senha" id="senha" class="form-control">
        </div>
        <div class="form-group">            
            <label for="telefone">Telefone:</label>
            <input type="text" name="telefone" placeholder="Telefone" id="telefone" class="form-control">
        </div>
        <input type="submit" value="Cadastrar" class="btn btn-primary">
    </form>
</div>










<?php include'pages/footer.php'?>