<?php
require_once "Psicologo.php";
require_once "Empresa.php";

$tipo = $_POST["tipo"];

$isPsicologo = $tipo == "psicologo";

if ($isPsicologo) {
    $objeto = new Psicologo(
        $_POST["nome"],
        $_POST["email"],
        $_POST["crp"],
        $_POST["especialidade"]
    );
} else {
    $objeto = new Empresa(
        $_POST["nome"],
        $_POST["email"],
        $_POST["cnpj"],
        $_POST["nomeEmpresa"]
    );
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dados Cadastrados - PsyLink</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            overflow: hidden;
        }
        body::before,
        body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
        }
        body::before {
            width: 300px;
            height: 300px;
            background: rgba(46, 204, 113, 0.25);
            top: -60px;
            left: -60px;
        }
        body::after {
            width: 250px;
            height: 250px;
            background: rgba(52, 152, 219, 0.25);
            bottom: -60px;
            right: -60px;
        }
        .card {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 24px;
            padding: 50px 60px;
            width: 100%;
            max-width: 460px;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.05);
            text-align: center;
        }
        .icone {
            font-size: 48px;
            margin-bottom: 16px;
        }
        h2 {
            font-size: 26px;
            color: white;
            margin-bottom: 8px;
        }
        .subtitulo {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 32px;
        }
        .dados {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 24px;
            text-align: left;
            margin-bottom: 32px;
            color: rgba(255, 255, 255, 0.85);
            font-size: 15px;
            line-height: 2;
        }
        .btn-voltar {
            display: inline-block;
            padding: 14px 40px;
            background-color: <?= $isPsicologo ? '#2ecc71' : '#3498db' ?>;
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: 0.3s;
            box-shadow: 0 4px 15px <?= $isPsicologo ? 'rgba(46, 204, 113, 0.4)' : 'rgba(52, 152, 219, 0.4)' ?>;
        }
        .btn-voltar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px <?= $isPsicologo ? 'rgba(46, 204, 113, 0.6)' : 'rgba(52, 152, 219, 0.6)' ?>;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icone"><?= $isPsicologo ? '🧠' : '🏢' ?></div>
        <h2>Cadastro realizado!</h2>
        <p class="subtitulo">Confira os dados informados abaixo</p>

        <div class="dados">
            <?= $objeto->exibirDados() ?>
        </div>

        <a href="index.php" class="btn-voltar">Voltar ao início</a>
    </div>
</body>
</html>