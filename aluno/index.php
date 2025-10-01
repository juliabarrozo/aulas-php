<?php 

require_once ('conexao.php');
// Parte de edição
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : null;
if($id) {
  $sql = "SELECT * FROM aluno WHERE id = :id";
  $stmt = $conn->prepare($sql);
  $stmt->bindParam(':id', $id);
  $stmt->execute();
  $resultEdit = $stmt->setFetchMode(PDO::FETCH_BOTH);
  $rowEdit = $stmt->fetch();
}

// Parte de insert
$sql = "SELECT * FROM aluno";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->setFetchMode(PDO::FETCH_BOTH);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro de Alunos</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f7f7f7;
      margin: 0;
      padding: 20px;
    }

    form {
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      max-width: 600px;
      margin-bottom: 40px;
    }

    form div {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    input[type="text"] {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 14px;
    }

    input[type="submit"],
    input[type="reset"] {
      margin-top: 15px;
      padding: 10px 20px;
      font-size: 14px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    input[type="submit"] {
      background-color: #4CAF50;
      color: white;
    }

    input[type="reset"] {
      background-color: #f44336;
      color: white;
      margin-left: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #4CAF50;
      color: white;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    a {
      color: #2196F3;
      text-decoration: none;
      margin: 0 5px;
    }

    a:hover {
      text-decoration: underline;
    }

  </style>
</head>

<body>
  <form action="salvar.php" method="post">
    <input type="hidden" name="id" value="<?php echo isset($rowEdit) ? $rowEdit['id'] : ''; ?>">
    <div>
      Nome: <input type="text" name="nome" value="<?php echo isset($rowEdit) ? $rowEdit['nome'] : ''; ?>">
      Ra: <input type="text" name="ra" value="<?php echo isset($rowEdit) ? $rowEdit['ra'] : ''; ?>">
    </div>
    <br>
    <input type="submit" value="Cadastrar">
    <input type="reset" value="Limpar">
  </form>
  <br>
  <br>
  <table border="1" width="100%">
    <thead>
      <tr>
        <th>id</th>
        <th>nome</th>
        <th>ra</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $stmt->fetch()) { ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['nome']; ?></td>
          <td><?php echo $row['ra']; ?></td>
          <td>
            <a href="index.php?id=<?php echo $row['id']; ?>">Editar</a> |
            <a href="excluir.php?id=<?php echo $row['id']; ?>">Excluir</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
  
</body>
</html>