<?php
$modo = $_GET['modo'] ?? 'visualizar';
$evento = $_GET['evento'] ?? '1';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evento <?php echo $evento; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="noticia-detalhe">
<?php if ($modo === 'editar'): ?>

    <h1>Editar Evento <?php echo $evento; ?></h1>
    <form method="POST" action="salvar_evento.php">
        <label>Título:</label><br>
        <input type="text" name="titulo" value="Evento <?php echo $evento; ?>"><br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao" rows="6">Descrição do evento <?php echo $evento; ?>...</textarea><br><br>

        <button type="submit">Salvar Alterações</button>
    </form>

<?php else: ?>

    <h1>Evento <?php echo $evento; ?></h1>
    <h2>Informações detalhadas sobre o evento</h2>
    <p>Descrição completa do evento <?php echo $evento; ?>...</p>

<?php endif; ?>

    <a href="index.php" class="btn-voltar">Voltar</a>
</div>

</body>
</html>
