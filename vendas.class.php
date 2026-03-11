<?php

   /**
    * Vendas
    */

   require_once 'connect.php';

   Class Vendas extends Connect
   {
    public function itensVendidos($iditem, $quant, $cliente, $email, $cpfcliente, $idUsuario, $perm)
   {
    $cpfcliente = intval(Connect::limpaCPF_CNPJ($cpfcliente));

    if($perm != 2){
        echo "Você não tem permissão!";
        exit();
    }

    $this->query = "SELECT * FROM `itens` WHERE `idItens`= '$iditem'";
    $this->result = mysqli_query($this->SQL, $this->query) or die(mysqli_error($this->SQL));

    if($this->result){
        //------Verificação da Venda-----------

        if($row = mysqli_fetch_array($this->result)){
            $q = $row['QuantItens'];
            $v = $row['QuantItensVend'];

            $quantotal = $v + $quant;

            if($q => $quantotal){

            }
        }
    }

    //------------------
   }else{
    header('Location: ../../views/vendas/index.php?alert=0');
   }

   }// itensVendidos

   public function idcliente($cpfCliente){
    $this->client = "SELECT * FROM `cliente` WHERE `cpfCliente` = '$cpfCliente'";

    if($this->resultcliente = mysqli_query($this->SQL, $this->cliente) or die (mysqli_error($this->SQL))){
        $row = mysqli_fetch_array($this->resultcliente);
        return $idCliente = $row['idCliente'];
    }
   }

   //----------itemNome

   public function itemNome($idItens){

    $query = "SELECT * FROM `produtos` WHERE `CodRefProduto` IN (SELECT `Produto_CodRefProduto` FROM `itens` WHERE `idItens` = '$idItens')";

    $result = mysqli_query($this->SQL, $query) or die (mysqli_error($this->SQL));

    $row = mysqli_fetch_array($result);

    if($row['NomeProduto'] != NULL){
        $resp = $row['NomeProduto'];
    }else{
        $resp = NULL;
    }

    return $resp;


   }
?>