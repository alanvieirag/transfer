<?php $title = 'Dashboard - File Manager'; ?>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Dashboard</h1>
            <p class="text-muted mb-0">Bem-vindo, <?= htmlspecialchars($currentUser['username']) ?>!</p>
        </div>
        <div>
            <a href="/dashboard/files" class="btn btn-primary">
                <i class="bi bi-files me-2"></i>
                Gerenciar Arquivos
            </a>
        </div>
    </div>
    
    <!-- Cards de Estatísticas -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card bg-dark border-secondary h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-25 rounded-circle p-3">
                                <i class="bi bi-files text-primary fs-1"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title text-muted mb-1">Total de Arquivos</h6>
                            <h3 class="mb-0"><?= number_format($fileStats['total_files'] ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card bg-dark border-secondary h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-25 rounded-circle p-3">
                                <i class="bi bi-download text-success fs-1"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title text-muted mb-1">Total de Downloads</h6>
                            <h3 class="mb-0"><?= number_format($fileStats['total_downloads'] ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card bg-dark border-secondary h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-25 rounded-circle p-3">
                                <i class="bi bi-hdd text-info fs-1"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title text-muted mb-1">Espaço Utilizado</h6>
                            <h3 class="mb-0"><?= $this->formatBytes($fileStats['total_size'] ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card bg-dark border-secondary h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-25 rounded-circle p-3">
                                <i class="bi bi-people text-warning fs-1"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title text-muted mb-1">Visitantes Únicos</h6>
                            <h3 class="mb-0"><?= number_format($downloadStats['unique_visitors'] ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Área de Upload -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-header border-secondary">
                    <h5 class="mb-0">
                        <i class="bi bi-cloud-upload me-2"></i>
                        Upload de Arquivos
                    </h5>
                </div>
                <div class="card-body">
                    <div class="upload-area" id="uploadArea">
                        <div class="text-center p-5">
                            <i class="bi bi-cloud-upload display-1 text-muted mb-3"></i>
                            <h5>Arraste e solte arquivos aqui</h5>
                            <p class="text-muted">ou</p>
                            <label for="fileInput" class="btn btn-primary">
                                <i class="bi bi-folder2-open me-2"></i>
                                Selecionar Arquivos
                            </label>
                            <input type="file" id="fileInput" multiple accept="<?= implode(',', \App\Core\Config::ALLOWED_MIME_TYPES) ?>" style="display: none;">
                        </div>
                    </div>
                    
                    <!-- Barra de Progresso -->
                    <div id="uploadProgress" style="display: none;">
                        <div class="progress mb-3">
                            <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                        </div>
                        <div class="text-center">
                            <span id="uploadStatus">Preparando upload...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Downloads Recentes -->
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card bg-dark border-secondary">
                <div class="card-header border-secondary">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history me-2"></i>
                        Downloads Recentes
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($recentDownloads)): ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-inbox display-4"></i>
                            <p class="mt-3">Nenhum download registrado ainda</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover">
                                <thead>
                                    <tr>
                                        <th>Arquivo</th>
                                        <th>IP</th>
                                        <th>Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentDownloads as $download): ?>
                                        <tr>
                                            <td>
                                                <i class="bi bi-file-earmark me-2"></i>
                                                <?= htmlspecialchars($download['original_filename']) ?>
                                            </td>
                                            <td>
                                                <code><?= htmlspecialchars($download['ip_address']) ?></code>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?= date('d/m/Y H:i', strtotime($download['download_date'])) ?>
                                                </small>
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
        
        <div class="col-lg-4 mb-4">
            <div class="card bg-dark border-secondary">
                <div class="card-header border-secondary">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Informações do Sistema
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Versão PHP:</span>
                        <span class="fw-bold"><?= PHP_VERSION ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Banco de Dados:</span>
                        <span class="fw-bold">SQLite 3</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Framework:</span>
                        <span class="fw-bold">Bootstrap 5.3</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tema:</span>
                        <span class="fw-bold">Dark</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Última Atualização:</span>
                        <span class="fw-bold"><?= date('d/m/Y H:i') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
