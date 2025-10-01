<?php 

require_once ('conexao.php'); 

$nome = $_REQUEST['nome'];
$ra = $_REQUEST['ra'];
$id = $_REQUEST['id'];

// Verifica se já existe aluno com esse RA
$sql_verifica = "SELECT * FROM aluno WHERE ra = :ra";
$stmt_verifica = $conn->prepare($sql_verifica);
$stmt_verifica->bindParam(':ra', $ra);
$stmt_verifica->execute();

$resultado = $stmt_verifica->fetch(PDO::FETCH_ASSOC);

if ($resultado) {

    $sql = "UPDATE aluno SET nome = :nome, ra= :ra WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':ra', $ra);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    // RA já existe, não insere
    header("Location: index.php?erro=ra_existente");
    exit();
} else {
    // RA não existe, insere
    $sql = "INSERT INTO aluno (nome, ra) VALUES (:nome, :ra)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':ra', $ra);
    $stmt->execute();

    header("Location: index.php?sucesso=1");
    exit();
}

?>
