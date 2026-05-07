<?php
// Inicia a sessão para recuperar os dados
// Os dados da $_SESSION ficam guardados temporariamente no servidor local

session_start();

// ============================================================
// 1. RECUPERANDO DADOS DA SESSÃO
// ============================================================

// Recupera o nome do pet armazenado na sessão.
// Caso a variável não exista, exibe "Não informado".
$nomePet = $_SESSION["nomePet"] ?? "Não informado";

// Recupera a espécie do pet salva na sessão.
// Se não existir valor, retorna "Não informado".
$especiePet = $_SESSION["especiePet"] ?? "Não informado";

// Recupera o sexo do pet armazenado na sessão.
// Caso não tenha sido definido, exibe "Não informado".
$sexoPet = $_SESSION["sexoPet"] ?? "Não informado";

// Recupera a lista de serviços escolhidos para o pet.
// Se nenhum serviço tiver sido selecionado, retorna "Nenhum".
$listaServicos = $_SESSION["listaServicos"] ?? "Nenhum";

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

    <meta charset="UTF-8">
    <meta name="author" content="Wanderley Lopes Batista">    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">     

    <link rel="stylesheet" href="css/estilo_petshop.css">

    <title>Comprovante do Pet</title>
</head>

<body>

    <!-- ============================================================
         EXIBIÇÃO DOS DADOS
    ============================================================ -->

    <div class="comprovante">

        <h3 class="titulo-comprovante">
            DADOS DO PET CADASTRADO
        </h3>

        <hr>
<!-- Exibe o nome do pet na página.
     O htmlspecialchars() protege contra códigos HTML maliciosos,
     convertendo caracteres especiais em texto seguro. -->
<p><strong>Nome:</strong> <?= htmlspecialchars($nomePet) ?></p>

<!-- Exibe a espécie do pet.
     O htmlspecialchars() evita problemas de segurança. -->
<p><strong>Espécie:</strong> <?= htmlspecialchars($especiePet) ?></p>

<!-- Exibe o sexo do pet.
       A função htmlspecialchars() protege a saída exibida no navegador. -->
<p><strong>Sexo:</strong> <?= htmlspecialchars($sexoPet) ?></p>

<!-- Exibe os serviços escolhidos para o pet.
       O htmlspecialchars() impede a execução de códigos HTML ou scripts. -->
<p><strong>Serviços:</strong> <?= htmlspecialchars($listaServicos) ?></p>
        <!-- BOTÃO DE IMPRESSÃO -->
        <button onclick="window.print()" class="botao-imprimir">
            Imprimir Comprovante
        </button>

    </div>

</body>
</html>