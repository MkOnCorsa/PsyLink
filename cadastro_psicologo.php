<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastro Psicólogo - PsyLink</title>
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
            background: rgba(52, 152, 219, 0.2);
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
        }
        .voltar {
            display: inline-block;
            margin-bottom: 24px;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }
        .voltar:hover {
            color: white;
        }
        h2 {
            font-size: 28px;
            color: white;
            margin-bottom: 8px;
        }
        .subtitulo {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 32px;
        }
        .campo {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 6px;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            color: white;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }
        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: rgba(46, 204, 113, 0.6);
            background: rgba(255, 255, 255, 0.12);
        }
        input::placeholder {
            color: rgba(255, 255, 255, 0.25);
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            margin-top: 8px;
            background-color: #2ecc71;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
        }
        .btn-submit:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.6);
        }
    </style>
</head>
<body>
    <div class="card">
        <a href="index.php" class="voltar">← Voltar</a>
        <h2>Cadastro de Psicólogo</h2>
        <p class="subtitulo">Preencha seus dados profissionais</p>

        <form action="processa.php" method="POST">
            <input type="hidden" name="tipo" value="psicologo">

            <div class="campo">
                <label>Nome</label>
                <input type="text" name="nome" placeholder="Ex: Dra. Ana Costa" required>
            </div>
            <div class="campo">
                <label>Email</label>
                <input type="email" name="email" placeholder="psicologo@email.com" required>
            </div>
            <div class="campo">
                <label>CRP</label>
                <input type="text" name="crp" placeholder="Ex: 06/123456" required>
            </div>
            <div class="campo">
                <label>Especialidade</label>
                <input type="text" name="especialidade" placeholder="Ex: Terapia Cognitivo-Comportamental" required>
            </div>

            <button type="submit" class="btn-submit">Cadastrar</button>
        </form>
    </div>
</body>
</html>