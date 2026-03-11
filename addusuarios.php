<?php

   require_once '../../App/auth.php';
   require_once '../../layout/script.php';

   echo $head;
   echo $header;
   echo $aside;
   echo '<div class="content-wrapper"></div>';
   echo '<!-- Content Header (Page Header) -->
   <section class="content-header">
   <h1>
   Adicionar <small>Usuario</small>
   </h1>
   <ol class="breadcrumb">
   <li><a><i></i> Home</a></li>
   <li>Usuário</li>
   </ol>
   </section>

   <!-- Main content -->
   <section class="content">
   <!-- Small boxes (Stat box) -->
   <div class="row">';

   echo ' <a href="./" class="btn btn-sucess">Voltar</a>
   <div class="row">
   <!-- left column -->
   <div class="col-md-6">
   <!-- general form elements -->
   <div class="box box-primary">
   <div class="box-header with-border">
   <h3 class="box-title">Usuário</h3>
   </div>

   <!-- /.box-header -->
   <!-- form start -->
   <form role="form" action="../../App/Database/insertprod.php" method="POST">
   <div class="box-body">
   <div class="form-group">
   <label for="exampleInputEmail1">Nome do Usuário</label>
   <input type="text" name="username" class="form-control" id="exampleInputEmail1" placeholder="Nome do usuário">
   </div>

   <div class="form-group">
   <label>E-mail do Usuário</label>
   <input type="text" name="email" class="form-control" id="exampleInputEmail" placeholder="E-mail do usuário">
   </div>

   <div class="form-group">
   <label>Digite uma senha</label>
   <input type="password" name="Password" class="form-control" id="exampleInputEmail1" placeholder="Password">
   </div>

   <input type="hidden" name="iduser" value="'.$idUsuario.">
   <!-- /.box-body -->

   <div class='box-footer'>

   <button type='submit' name='update' class='btn btn-primary' value='Cadastrar'>Cadastrar</button>

   <a class='btn btn-danger' href='../../views/prod'>Cancelar</a>

   </div>

   <input id='arquivo' name='arquivo' type='file' class='form-control input-1g' placeholder='Imagem'>
   
   <select type='permissao'>
   <option value='1'></option>
   <option value='2'></option>
   </select>

   <div class='box-footer'>
   <button type='submit' name='update' class='btn btn-primary' value='Cadastrar'>Cadastrar</button>
   <a class='btn btn-danger' href='../../views/prod'>Cancelar</a>
   </div>

   </form>
   </div>

   <!-- /.box -->

   </div>

   </div>';

   echo '</div>';
   echo '</div>';
   echo '</section>';
   echo '</div>';
   echo $footer;
   echo $javascript;
?>