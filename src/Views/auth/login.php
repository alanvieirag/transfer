<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-6 col-lg-4">
            <div class="card bg-dark border-secondary shadow-lg">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="display-1 mb-3">📁</div>
                        <h2 class="fw-bold text-light">File Manager</h2>
                        <p class="text-muted">Sistema de Gerenciamento de Arquivos</p>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>
                            <?= htmlspecialchars($success) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="/login">
                        <div class="mb-3">
                            <label for="username" class="form-label">Usuário</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-light">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" class="form-control bg-dark text-light border-secondary" 
                                       id="username" name="username" required autofocus
                                       placeholder="Digite seu usuário">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label">Senha</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-light">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" class="form-control bg-dark text-light border-secondary" 
                                       id="password" name="password" required
                                       placeholder="Digite sua senha">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Entrar
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Usuário padrão: <code>admin</code> | Senha: <code>admin123</code>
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
