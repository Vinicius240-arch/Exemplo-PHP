<?php
$mensagem = "";
if($_SERVER['REQUEST_METHOD'] == 'POST') {
     // $mensagem = " olá ";
     /*
     if($_POST['periodo'] == 'm') {
        $mensagem= 'bom dia ';
     }else if($_POST['periodo'] == 't'){
        $mensagem= 'boa tarde ';
     }else{
         $mensagem='boa noite ';
     }
         */
        swicth($_POST['periodo']) 
        {
            case 'm'; 
                $mensagem = 'bom dia';
                break;
            case 't':
                $mensagem = 'boa tarde';
                    break;
            defalt:
                $mensagem = 'boa noite';
        }
      $mensagem .= $_POST['nome'];
      // $mensagem = $mensagem . $_POST['nome']
} else {
    $mensagem = "digite seu nome: ";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Estruturas de controle</title>

    </head>
    <body>
        <form action="controle.php" method="post">
            <label for="nome">Nome</label>
            <input type="text" name="nome" />
            <select name="periodo">
                <option value="m">manhã</option>
                <option value="t">tarde</option>
                <option value="n">noite</option>
            </select>
            <button type="submit">Enviar</button>
        </form>
        <P><?= $mensagem ?></P>
    </body>
</html>