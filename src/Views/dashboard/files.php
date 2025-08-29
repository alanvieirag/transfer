<?php $title = 'Gerenciar Arquivos - File Manager'; ?>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Gerenciar Arquivos</h1>
            <p class="text-muted mb-0">Visualize e gerencie todos os arquivos do sistema</p>
        </div>
        <div>
            <a href="/dashboard" class="btn btn-secondary me-2">
                <i class="bi bi-arrow-left me-2"></i>
                Voltar
            </a>
        </div>
    </div>
    
    <!-- Barra de Busca -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form method="GET" action="/dashboard/files" class="d-flex">
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-light">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control bg-dark text-light border-secondary" 
                           name="search" value="<?= htmlspecialchars($search) ?>" 
                           placeholder="Buscar arquivos...">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>
                        Buscar
                    </button>
                </div>
            </form>
        </div>
        <div class="col-md-6 text-end">
            <?php if ($search): ?>
                <a href="/dashboard/files" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-2"></i>
                    Limpar Busca
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Lista de Arquivos -->
    <div class="card bg-dark border-secondary">
        <div class="card-header border-secondary">
            <h5 class="mb-0">
                <i class="bi bi-files me-2"></i>
                Arquivos (<?= count($files) ?>)
            </h5>
        </div>
        <div class="card-body">
            <?php if (empty($files)): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-inbox display-1"></i>
                    <h4 class="mt-3">Nenhum arquivo encontrado</h4>
                    <p class="mb-4">
                        <?= $search ? 'Nenhum arquivo corresponde à sua busca.' : 'Comece fazendo upload de arquivos no dashboard.' ?>
                    </p>
                    <?php if (!$search): ?>
                        <a href="/dashboard" class="btn btn-primary">
                            <i class="bi bi-cloud-upload me-2"></i>
                            Fazer Upload
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th>Arquivo</th>
                                <th>Tamanho</th>
                                <th>Tipo</th>
                                <th>Upload</th>
                                <th>Downloads</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($files as $file): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-file-earmark me-3 fs-4"></i>
                                            <div>
                                                <div class="fw-bold"><?= htmlspecialchars($file['original_filename']) ?></div>
                                                <small class="text-muted">
                                                    Token: <code><?= htmlspecialchars($file['share_token']) ?></code>
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= $this->formatBytes($file['file_size']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted"><?= htmlspecialchars($file['mime_type']) ?></small>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?= date('d/m/Y H:i', strtotime($file['upload_date'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?= number_format($file['download_count']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($file['access_password']): ?>
                                            <span class="badge bg-warning">
                                                <i class="bi bi-lock me-1"></i>
                                                Protegido
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-unlock me-1"></i>
                                                Público
                                            </span>
                                        <?php endif; ?>
                                        
                                        <?php if ($file['expires_at']): ?>
                                            <br>
                                            <small class="text-muted">
                                                Expira: <?= date('d/m/Y', strtotime($file['expires_at'])) ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    onclick="showShareModal(<?= htmlspecialchars(json_encode($file)) ?>)">
                                                <i class="bi bi-share"></i>
                                            </button>
                                            <a href="/dashboard/files/<?= $file['id'] ?>" 
                                               class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                                    onclick="deleteFile(<?= $file['id'] ?>, '<?= htmlspecialchars($file['original_filename']) ?>')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal de Compartilhamento -->
<div class="modal fade" id="shareModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title">
                    <i class="bi bi-share me-2"></i>
                    Configurar Compartilhamento
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="shareForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nome do Arquivo</label>
                                <input type="text" class="form-control bg-dark text-light border-secondary" 
                                       id="shareFileName" readonly>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Link de Download</label>
                                <div class="input-group">
                                    <input type="text" class="form-control bg-dark text-light border-secondary" 
                                           id="shareLink" readonly>
                                    <button type="button" class="btn btn-outline-secondary" onclick="copyLink()">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Token de Compartilhamento</label>
                                <div class="input-group">
                                    <input type="text" class="form-control bg-dark text-light border-secondary" 
                                           id="shareToken" readonly>
                                    <button type="button" class="btn btn-outline-warning" onclick="regenerateToken()">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tipo de Acesso</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="accessType" 
                                           id="publicAccess" value="public" checked>
                                    <label class="form-check-label" for="publicAccess">
                                        <i class="bi bi-unlock me-2"></i>
                                        Público (sem senha)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="accessType" 
                                           id="protectedAccess" value="protected">
                                    <label class="form-check-label" for="protectedAccess">
                                        <i class="bi bi-lock me-2"></i>
                                        Protegido por senha
                                    </label>
                                </div>
                            </div>
                            
                            <div class="mb-3" id="passwordField" style="display: none;">
                                <label for="accessPassword" class="form-label">Senha de Acesso</label>
                                <input type="password" class="form-control bg-dark text-light border-secondary" 
                                       id="accessPassword" name="access_password" 
                                       placeholder="Deixe em branco para remover senha">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Data de Expiração</label>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="unlimitedAccess" checked>
                                    <label class="form-check-label" for="unlimitedAccess">
                                        Acesso ilimitado
                                    </label>
                                </div>
                                <input type="datetime-local" class="form-control bg-dark text-light border-secondary" 
                                       id="expiresAt" name="expires_at" disabled>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>
                        Salvar Configurações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentFile = null;

function showShareModal(file) {
    currentFile = file;
    
    // Preencher campos
    document.getElementById('shareFileName').value = file.original_filename;
    document.getElementById('shareLink').value = window.location.origin + '/download/' + file.share_token;
    document.getElementById('shareToken').value = file.share_token;
    
    // Configurar tipo de acesso
    if (file.access_password) {
        document.getElementById('protectedAccess').checked = true;
        document.getElementById('passwordField').style.display = 'block';
        document.getElementById('accessPassword').value = '';
    } else {
        document.getElementById('publicAccess').checked = true;
        document.getElementById('passwordField').style.display = 'none';
    }
    
    // Configurar data de expiração
    if (file.expires_at) {
        document.getElementById('unlimitedAccess').checked = false;
        document.getElementById('expiresAt').disabled = false;
        document.getElementById('expiresAt').value = file.expires_at.replace(' ', 'T');
    } else {
        document.getElementById('unlimitedAccess').checked = true;
        document.getElementById('expiresAt').disabled = true;
    }
    
    // Mostrar modal
    new bootstrap.Modal(document.getElementById('shareModal')).show();
}

function copyLink() {
    const linkInput = document.getElementById('shareLink');
    linkInput.select();
    document.execCommand('copy');
    
    // Feedback visual
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-check"></i>';
    btn.classList.remove('btn-outline-secondary');
    btn.classList.add('btn-success');
    
    setTimeout(() => {
        btn.innerHTML = originalText;
        btn.classList.remove('btn-success');
        btn.classList.add('btn-outline-secondary');
    }, 2000);
}

function regenerateToken() {
    if (confirm('Tem certeza que deseja gerar um novo token? O link atual deixará de funcionar.')) {
        // Marcar para regenerar token
        document.getElementById('regenerateToken').value = '1';
    }
}

function deleteFile(fileId, fileName) {
    if (confirm(`Tem certeza que deseja excluir o arquivo "${fileName}"? Esta ação não pode ser desfeita.`)) {
        fetch(`/dashboard/files/${fileId}/delete`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erro ao excluir arquivo: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro interno do servidor');
        });
    }
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Controle do tipo de acesso
    document.querySelectorAll('input[name="accessType"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const passwordField = document.getElementById('passwordField');
            if (this.value === 'protected') {
                passwordField.style.display = 'block';
            } else {
                passwordField.style.display = 'none';
                document.getElementById('accessPassword').value = '';
            }
        });
    });
    
    // Controle da data de expiração
    document.getElementById('unlimitedAccess').addEventListener('change', function() {
        const expiresAt = document.getElementById('expiresAt');
        expiresAt.disabled = this.checked;
        if (this.checked) {
            expiresAt.value = '';
        }
    });
    
    // Form de compartilhamento
    document.getElementById('shareForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!currentFile) return;
        
        const formData = new FormData();
        formData.append('regenerate_token', document.getElementById('regenerateToken').value || '0');
        
        const accessType = document.querySelector('input[name="accessType"]:checked').value;
        if (accessType === 'protected') {
            formData.append('access_password', document.getElementById('accessPassword').value);
        } else {
            formData.append('access_password', '');
        }
        
        if (!document.getElementById('unlimitedAccess').checked) {
            formData.append('expires_at', document.getElementById('expiresAt').value);
        } else {
            formData.append('unlimited_access', '1');
        }
        
        fetch(`/dashboard/files/${currentFile.id}/update`, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erro ao atualizar arquivo: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro interno do servidor');
        });
    });
});
</script>
