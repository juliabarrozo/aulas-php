<?php 

require_once ('conexao.php'); 
$id = $_REQUEST['id'];

$sql = "DELETE FROM aluno WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

header("Location: index.php");
?>