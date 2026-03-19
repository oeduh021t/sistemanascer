<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>NASCER - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            /* Imagem de fundo ocupando 100% da tela */
            background-image: url('img/Nascer.jpg'); 
            background-size: cover; 
            background-position: center; 
            background-attachment: fixed;
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0;
            position: relative;
        }

        /* Camada para escurecer levemente a imagem de fundo e melhorar o contraste */
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.3); /* Escurece 30% a imagem de fundo */
            z-index: 1;
        }

        .login-card { 
            width: 100%; 
            max-width: 400px; 
            border: none; 
            border-radius: 20px; 
            position: relative;
            z-index: 2; 
            /* Efeito de Vidro Fosco (Glassmorphism) */
            background: rgba(255, 255, 255, 0.9); 
            backdrop-filter: blur(10px); 
        }

        .btn-nascer { 
            background-color: #2c3e50; 
            color: white; 
            border-radius: 10px; 
            padding: 12px; 
            transition: all 0.3s;
            border: none;
        }

        .btn-nascer:hover { 
            background-color: #1a252f; 
            color: white; 
            transform: translateY(-2px);
            shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
        }
    </style>
</head>
<body>

<div class="card login-card shadow-lg p-4">
    <div class="text-center mb-4">
        <img src="img/Nascer.jpg" alt="Logo Nascer" class="img-fluid mb-3 rounded shadow-sm" style="max-height: 80px;">
        <h5 class="fw-bold text-dark mb-0">Portal do Colaborador</h5>
        <small class="text-muted">HMDL - Maternidade</small>
    </div>

    <?php if(isset($_GET['erro'])): ?>
        <div class="alert alert-danger py-2 small text-center border-0 shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> Usuário ou senha inválidos.
        </div>
    <?php endif; ?>

    <form action="modulos/auth.php" method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold text-dark">Usuário</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-person text-primary"></i></span>
                <input type="text" name="usuario" class="form-control border-start-0" placeholder="Digite seu login" required autofocus>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-bold text-dark">Senha</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-primary"></i></span>
                <input type="password" name="senha" class="form-control border-start-0" placeholder="******" required>
            </div>
        </div>
        <button type="submit" class="btn btn-nascer w-100 fw-bold shadow">
            ACESSAR <i class="bi bi-box-arrow-in-right ms-2"></i>
        </button>
    </form>

    <div class="text-center mt-4 border-top pt-3">
        <small class="text-muted" style="font-size: 0.75rem;">
            &copy; 2026 Maternidade Domingos Lourenço <br> 
            <strong>TI Central</strong>
        </small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
