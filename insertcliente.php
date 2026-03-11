<?php

    require_once '../auth.php';
    require_once '../Models/cliente.class.php';

    if(isset($_POST['upload']) == 'Cadastrar') {
        $NomeCliente = $_POST['NomeCliente'];

        //---Fabricante---//
        $CPFCliente = $_POST['CPFCliente'];
        $EmailCliente = $_POST['EmailCliente'];

        //--Representante--//

        if($NomeCliente != NULL && $CPFCliente != NULL $EmailCliente != NULL){
            if (!isset($_POST['idCliente'])){
                $cliente->InsertCliente($NomeCliente, $CPFCliente, $EmailCliente, $iduser);
            }else{
                $idCliente = $_POST['idCliente'];
                $fabricante->UpdateCliente($idCliente, $NomeCliente, $CPFCliente, $idUsuario, $perm);
            }
        }else{
            header('Location: ../../views/cliente/index.php?alert=3');
        }
    }else{
        header('Location: ../../views/cliente/index.php');
    }

?>