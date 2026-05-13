<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PsyLink</title>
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
            padding: 60px 70px;
            display: flex;
            flex-direction: column;
            align-items: center;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.05);
        }
        .titulo {
            font-size: 52px;
            font-weight: bold;
            color: white;
            margin-bottom: 12px;
            letter-spacing: -1px;
        }
        .slogan {
            font-size: 17px;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 40px;
        }
        .botoes {
            display: flex;
            gap: 16px;
        }
        .btn {
            padding: 14px 32px;
            font-size: 16px;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 500;
        }
        .psicologo {
            background-color: #2ecc71;
            color: white;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
        }
        .psicologo:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.6);
        }
        .empresa {
            background: rgba(255, 255, 255, 0.12);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }
        .empresa:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
        }
        a {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1 class="titulo">PsyLink</h1>
        <p class="slogan">Conectando quem precisa a quem pode ajudar</p>
        <div class="botoes">
            <a href="cadastro_psicologo.php">
                <button class="btn psicologo">Sou Psicólogo</button>
            </a>
            <a href="cadastro_empresa.php">
                <button class="btn empresa">Sou Empresa</button>
            </a>
        </div>
    </div>
</body>
</html>