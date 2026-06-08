<?php
session_start();

// Pega o pet escolhido que veio pela URL da página anterior (ex: pipoca ou mel)
$pet_escolhido = $_GET['pet'] ?? '';

// Se o formulário for enviado (quando clicar no botão Quero Adotar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_responsavel = $_POST['nome_resp'] ?? 'Adotante';
    $pet_para_adotar = $_POST['pet_id'] ?? '';

    if (!empty($pet_para_adotar)) {
        // 1. Salva na sessão que este pet específico agora está ADOTADO
        $_SESSION['adotados'][$pet_para_adotar] = true;
        
        // 2. Guarda uma mensagem de sucesso para mostrar na página de adoção
        $_SESSION['mensagem_sucesso'] = "Parabéns, $nome_responsavel! Você agora é o responsável oficial pela adoção. 🐾";
        
        // 3. Redireciona na hora de volta para a página principal de adoção
        header("Location: adocao.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Informações do Responsável - VetKet</title>
    <link rel="stylesheet" href="css/stylecopy.css">
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">Nossa clínica de agendamento do Vetket</div>
            <ul class="menu">
                <li><a href="base.html">Início</a></li>
                <li><a href="agendamento.html">Agendamento</a></li>
                <li><a href="listar.html">Listar</a></li>
                <li><a href="adocao.php">Adotar</a></li>
                <li><a href="sobre.html">Sobre</a></li>
                <li><a href="login.php">Sair</a></li>
            </ul>
        </nav>
    </header>

    <section class="form-section">
        <h2>Termo de Responsabilidade de Adoção</h2>
        <p style="margin-bottom: 20px; color: #718096;">
            Preencha seus dados para finalizar a adoção do(a) <strong><?php echo ucfirst($pet_escolhido); ?></strong>.
        </p>

        <form method="POST" class="form-card">
            
            <input type="hidden" name="pet_id" value="<?php echo htmlspecialchars($pet_escolhido); ?>">

            <label for="nome_resp">Seu Nome Completo:</label>
            <input type="text" id="nome_resp" name="nome_resp" required placeholder="Digite seu nome completo">
                 
            <label for="cpf">CPF:</label>
            <input type="text" id="cpf" name="cpf" required placeholder="000.000.000-00">
            
            <label for="telefone">Telefone para Contato:</label>
            <input type="text" id="telefone" name="telefone" required placeholder="(00) 00000-0000">

            <button type="submit">Quero Adotar</button>
        </form>
        
        <div class="btn-container" style="margin-top: 15px;">
            <a href="adocao.php" class="btn-voltar">Cancelar</a>
        </div>
    </section>

</body>
</html>