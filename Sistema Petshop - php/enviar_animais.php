<?php
// ============================================================
// INICIA A SESSÃO
// ============================================================
// Permite guardar dados e usar em outra página (comprovante.php)
session_start();


// ============================================================
// FUNÇÃO PRINCIPAL DO SISTEMA
// ============================================================
// Essa função será executada quando o formulário for enviado
function cadastrarPet() {

  // ==========================================================
  // 1) PEGAR DADOS DO FORMULÁRIO (POST)
  // ==========================================================
  // O operador ?? evita erro caso o campo não exista

  $nomePet     = $_POST["nome"] ?? "";
  $especiePet  = $_POST["especie"] ?? "";
  $dataPet     = $_POST["data"] ?? "";


  // ==========================================================
  // 2) TRATAR O SEXO
  // ==========================================================

  // Valor padrão
  $sexoPet = "Não informado";

  // Se o usuário marcou alguma opção
  // Verifica se o campo "sexo" foi enviado pelo formulário.
  // O isset() retorna verdadeiro caso a variável exista.
if (isset($_POST["sexo"])) {

    // Recebe o valor enviado pelo formulário
    // e armazena na variável $sexoPet.
    $sexoPet = $_POST["sexo"];
}

  // ==========================================================
  // 3) TRATAR OS SERVIÇOS (CHECKBOX)
  // ==========================================================
  // Como é um array (serv[]), usamos foreach
  // Define inicialmente que nenhum serviço foi selecionado.
  $listaServicos = "Nenhum";

  // Verifica se o campo "serv" foi enviado pelo formulário.
  // Geralmente esse campo vem de checkbox múltiplo.
  if (isset($_POST["serv"])) {

   // O implode() junta os valores do array em uma única String.
    // ", " será o separador entre os serviços.
    //
    // Exemplo:
    // ["Banho", "Tosa", "Consulta"]
    //
    // Resultado:
    // "Banho, Tosa, Consulta"
    $listaServicos = implode(", ", $_POST["serv"]);
  }


  // ==========================================================
  // 4) TRATAR DATA
  // ==========================================================
  // Se quiser deixar mais bonito (formato brasileiro)

  // Verifica se a variável $dataPet possui algum valor.
  // O !empty() retorna verdadeiro caso a variável não esteja vazia.
if (!empty($dataPet)) {

    // Converte a data para o formato brasileiro.
    //
    // strtotime():
    // transforma a data em formato de texto para timestamp.
    //
    // date("d/m/Y"):
    // formata a data para dia/mês/ano.
    //
    // Exemplo:
    // 2026-05-07 → 07/05/2026
    $dataPet = date("d/m/Y", strtotime($dataPet));

} else {

    // Caso nenhuma data tenha sido informada,
    // define um texto padrão.
    $dataPet = "Não informada";
}
 


  // ==========================================================
  // 5) SALVAR DADOS NA SESSÃO
  // ==========================================================

 // Salva o nome do pet na sessão.
// Esse valor poderá ser utilizado em outras páginas do sistema.
$_SESSION["nomePet"] = $nomePet;

// Salva a espécie do pet na sessão.
$_SESSION["especiePet"] = $especiePet;

// Salva o sexo do pet na sessão.
$_SESSION["sexoPet"] = $sexoPet;

// Salva a lista de serviços escolhidos.
$_SESSION["listaServicos"] = $listaServicos;

// Salva a data cadastrada do pet.
$_SESSION["dataPet"] = $dataPet;


  // ==========================================================
  // 6) REDIRECIONAR PARA O COMPROVANTE
  // ==========================================================

  header("Location: comprovante.php");
  exit();
}


// ============================================================
// EXECUTA A FUNÇÃO SOMENTE SE FOR ENVIO VIA POST
// ============================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  cadastrarPet();
} else {

  // ==========================================================
  // PROTEÇÃO: SE ACESSAR DIRETO O ARQUIVO
  // ==========================================================

  echo "<h3>Acesso inválido.</h3>";
  echo "<p>Por favor, acesse o formulário de cadastro.</p>";
}
?>