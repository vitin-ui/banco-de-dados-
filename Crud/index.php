<?php
/**
 * Projeto de aplicação CRUD utilizando PDO - Agenda de Contatos
 *
 * Alexandre Bezerra Barbosa
 */
 
// Verificar se foi enviando dados via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (isset($_POST["id"]) && $_POST["id"] != null) ? $_POST["id"] : "";
    $nome = (isset($_POST["nome"]) && $_POST["nome"] != null) ? $_POST["nome"] : "";
    $email = (isset($_POST["email"]) && $_POST["email"] != null) ? $_POST["email"] : "";
$profissao = (isset($_POST["profissao"]) && $_POST["profissao"] != null) ? $_POST["profissao"] : "";
 $bairro = (isset($_POST["bairro"]) && $_POST["bairro"] != null) ? $_POST["bairro"] : "";
} else if (!isset($id)) {
     // Se não foi setado nenhum valor para variável $id
     $id = (isset($_GET["id"]) && $_GET["id"] != null) ? $_GET["id"] : "";
     $nome = NULL;
     $email = NULL;
    $profissao = NULL;
     $bairro = NULL;
  }
// Cria a conexão com o banco de dados
try {
    $conexao = new PDO("mysql:host=localhost;dbname=crud", "root", "");
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->exec("set names utf8");
} catch (PDOException $erro) {
    echo "Erro na conexão:".$erro->getMessage();
}
 
// Bloco If que Salva os dados no Banco - atua como Create e Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "save" && $nome != "") {
    try {
 if ($id != "") {
    $stmt = $conexao->prepare("UPDATE profissao SET nome=?, email=?, profissao=?, bairro=? WHERE id = ?");
    $stmt->bindParam(5, $id);
} else {
    $stmt = $conexao->prepare("INSERT INTO profissao (nome, email, profissao, bairro) VALUES (?, ?, ?, ?)");
}
$stmt->bindParam(1, $nome);
$stmt->bindParam(2, $email);
$stmt->bindParam(3, $profissao);
$stmt->bindParam(4, $bairro);
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                echo "Dados cadastrados com sucesso!";
                $id = null;
                $nome = null;
                $email = null;
                $profissao = null;
                $bairro = null;
            } else {
                echo "Erro ao tentar efetivar cadastro";
            }
        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }
    } catch (PDOException $erro) {
        echo "Erro: ".$erro->getMessage();
    }
}
 
// Bloco if que recupera as informações no formulário, etapa utilizada pelo Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "upd" && $id != "") {
    try {
        $stmt = $conexao->prepare("SELECT * FROM profissao WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            $rs = $stmt->fetch(PDO::FETCH_OBJ);
            $id = $rs->id;
            $nome = $rs->nome;
            $email = $rs->email;
            $profissao = $rs->profissão;
            $bairro = $rs->bairro;
        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }
    } catch (PDOException $erro) {
        echo "Erro: ".$erro->getMessage();
    }
}
 
// Bloco if utilizado pela etapa Delete
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "del" && $id != "") {
    try {
        $stmt = $conexao->prepare("DELETE FROM profissao WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            echo "Registo foi excluído com êxito";
            $id = null;
        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }
    } catch (PDOException $erro) {
        echo "Erro: ".$erro->getMessage();
    }
}
?>
<!DOCTYPE html>
    <html>
        <head>

        <link rel="stylesheet" href="style.css">
            <meta charset="UTF-8">
            <title>Agenda de profissão</title>
        </head>
        <body>
            <center>
                <table border="" width="1200px" >
                   


            <form action="?act=save" method="POST" name="form1" >
                <h1>Agenda de profissões</h1>
                <hr>
                <input type="hidden" name="id" <?php
                 
                // Preenche o id no campo id com um valor "value"
                if (isset($id) && $id != null || $id != "") {
                    echo "value=\"{$id}\"";
                }
                ?> />
                Nome:
               <input type="text" name="nome" <?php
 
               // Preenche o nome no campo nome com um valor "value"
               if (isset($nome) && $nome != null || $nome != "") {
                   echo "value=\"{$nome}\"";
               }
               ?> />
               E-mail:
               <input type="text" name="email" <?php
 
               // Preenche o email no campo email com um valor "value"
               if (isset($email) && $email != null || $email != "") {
                   echo "value=\"{$email}\"";
               }
               ?> />
               profissao:
               
               <input type="text" name="profissão" <?php
 
               // Preenche o profissão no campo profissão com um valor "value"
               if (isset($profissao) && $profissao != null || $profissao != "") {
                   echo "value=\"{$profissao}\"";
               }
               ?> />
               bairro:
               <input type="text" name="bairro" <?php

// Preenche a bairro no campo bairro com um valor "value"
if (isset($bairro) && $bairro != null || $bairro != "") {
    echo "value=\"{$bairro}\"";
}
?> />
               <input type="submit" value="salvar" />
               <input type="reset" value="Novo" />
               <hr>
            </form>
            <table border="1" width="100%">
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>profissão</th>
                            <th>bairro</th>
                    <th>Ações</th>
                </tr>
                <?php
// Bloco que realiza o papel do Read - recupera os dados e apresenta na tela
try {
    $stmt = $conexao->prepare("SELECT * FROM profissao");
    if ($stmt->execute()) {
        while ($rs = $stmt->fetch(PDO::FETCH_OBJ)) {
            echo "<tr>";
            echo "<td>".$rs->nome."</td><td>".$rs->email."</td><td>".$rs->profissao."</td><td>".$rs->bairro."</td><td><center><a href=\"?act=upd&id=".$rs->id."\">[Alterar]</a>"
                ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"
                ."<a href=\"?act=del&id=".$rs->id."\">[Excluir]</a></center></td>";
            echo "</tr>";
        }
    } else {
        echo "Erro: Não foi possível recuperar os dados do banco de dados";
    }
} catch (PDOException $erro) {
    echo "Erro: ".$erro->getMessage();
                    echo "Erro: ".$erro->getMessage();
                }
                ?>
            </table>
        </body>
    </html>