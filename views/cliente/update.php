<?php
    require "../../autoload.php";

    // Construir o objeto do Fornecedor
    $fornecedor = new Cliente();
    $fornecedor->setNome($_POST['nome']);
    $fornecedor->setCpf($_POST['cpf']);
    $fornecedor->setEmail($_POST['email']);
    $fornecedor->setTelefone($_POST['telefone']);
    $fornecedor->setId($_POST['id']);

    // Atualizar registro no Banco de Dados
    $dao = new FornecedorDAO();
    $dao->update($fornecedor);

    // Redirecionar para o index (Comentar quando não funcionar)
    header('Location: index.php');