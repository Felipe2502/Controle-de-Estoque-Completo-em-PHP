<?php

    require_once '../auth.php';
    require_once ('../Models/cliente.class.php');

    if(isset($_POST['id']) > 0 &&
    !empty($_POST['qtd']) &&
    !empty($_POST['nomeCliente']) &&
    !empty($_POST['emailCliente']) &&
    !empty($_POST['cpfcliente'])){
        $id = $_POST['id'];
        $quant = $_POST['qtd'];
        $cliente = $_POST['nomeCliente'];
        $cpfcliente = $_POST['cpfcliente'];
        $vendas = new Vendas;
        $vendas->ItensVendidos($id, $quant, $cliente, $email, $cpfcliente, $idUsuario, $perm);
    }else{
        $_SESSION['msg'] = 'Falta preencher alguns campos obrigatórios!';
        header('Location: ../../views/vendas/');
    }

?>