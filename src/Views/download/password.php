<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arquivo Protegido - File Manager</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #212529;
            color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .card {
            border: 1px solid #495057;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        
        .form-control {
            background-color: #212529;
            border: 1px solid #495057;
            color: #f8f9fa;
        }
        
        .form-control:focus {
            background-color: #212529;
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            color: #f8f9fa;
        }
        
        .btn {
            border-radius: 0.5rem;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-4">
                <div class="card bg-dark border-secondary">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="display-1 mb-3">🔒</div>
                            <h3 class="fw-bold text-light">Arquivo Protegido</h3>
                            <p class="text-muted">Este arquivo está protegido por senha</p>
                        </div>
                        
                        <?php if (isset($error) && $error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <?= htmlspecialchars($error) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-file-earmark me-3 fs-4"></i>
                                <div>
                                    <div class="fw-bold"><?= htmlspecialchars($file['original_filename']) ?></div>
                                    <small class="text-muted">
                                        <?= $this->formatBytes($file['file_size']) ?> • 
                                        <?= htmlspecialchars($file['mime_type']) ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <form method="POST" action="/download/<?= htmlspecialchars($file['share_token']) ?>">
                            <div class="mb-4">
                                <label for="password" class="form-label">Senha de Acesso</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-light">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" class="form-control" 
                                           id="password" name="password" required autofocus
                                           placeholder="Digite a senha do arquivo">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                                <i class="bi bi-download me-2"></i>
                                Baixar Arquivo
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Entre em contato com o proprietário do arquivo para obter a senha
                            </small>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <small class="text-muted">
                        &copy; <?= date('Y') ?> File Manager. Sistema seguro e profissional.
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
