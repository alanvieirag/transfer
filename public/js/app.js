// JavaScript customizado para o File Manager

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar funcionalidades
    initUploadArea();
    initTooltips();
    initAlerts();
    
    // Verificar se há mensagens de erro/sucesso na URL
    checkUrlMessages();
});

// Inicializar área de upload com drag & drop
function initUploadArea() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const uploadProgress = document.getElementById('uploadProgress');
    const progressBar = uploadProgress?.querySelector('.progress-bar');
    const uploadStatus = document.getElementById('uploadStatus');
    
    if (!uploadArea || !fileInput) return;
    
    // Drag & Drop
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });
    
    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
    });
    
    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFiles(files);
        }
    });
    
    // Click para selecionar arquivos
    uploadArea.addEventListener('click', function() {
        fileInput.click();
    });
    
    // Mudança no input de arquivo
    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFiles(this.files);
        }
    });
    
    function handleFiles(files) {
        Array.from(files).forEach(file => {
            uploadFile(file);
        });
    }
    
    function uploadFile(file) {
        // Validar arquivo
        if (!validateFile(file)) {
            return;
        }
        
        // Mostrar progresso
        showUploadProgress();
        
        const formData = new FormData();
        formData.append('file', file);
        
        // Simular progresso (em produção, usar XMLHttpRequest para progresso real)
        let progress = 0;
        const progressInterval = setInterval(() => {
            progress += Math.random() * 15;
            if (progress > 90) progress = 90;
            updateProgress(progress);
        }, 200);
        
        fetch('/dashboard/upload', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            clearInterval(progressInterval);
            
            if (data.success) {
                updateProgress(100);
                uploadStatus.textContent = 'Upload concluído com sucesso!';
                
                // Recarregar página após 1 segundo
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                uploadStatus.textContent = 'Erro: ' + data.message;
                uploadStatus.classList.add('text-danger');
            }
        })
        .catch(error => {
            clearInterval(progressInterval);
            console.error('Erro:', error);
            uploadStatus.textContent = 'Erro interno do servidor';
            uploadStatus.classList.add('text-danger');
        });
    }
    
    function validateFile(file) {
        const maxSize = 100 * 1024 * 1024; // 100MB
        const allowedTypes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain',
            'text/csv',
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'application/zip',
            'application/x-rar-compressed',
            'application/x-7z-compressed',
            'video/mp4',
            'video/webm',
            'audio/mpeg',
            'audio/wav'
        ];
        
        if (file.size > maxSize) {
            showAlert('O arquivo é muito grande. Tamanho máximo: 100MB', 'danger');
            return false;
        }
        
        if (!allowedTypes.includes(file.type)) {
            showAlert('Tipo de arquivo não permitido', 'danger');
            return false;
        }
        
        return true;
    }
    
    function showUploadProgress() {
        uploadProgress.style.display = 'block';
        uploadArea.style.display = 'none';
    }
    
    function updateProgress(percent) {
        if (progressBar) {
            progressBar.style.width = percent + '%';
            progressBar.setAttribute('aria-valuenow', percent);
        }
    }
}

// Inicializar tooltips do Bootstrap
function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Inicializar alertas
function initAlerts() {
    // Auto-hide para alertas
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
}

// Verificar mensagens na URL
function checkUrlMessages() {
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');
    const success = urlParams.get('success');
    
    if (error) {
        showAlert(decodeURIComponent(error), 'danger');
        // Limpar parâmetro da URL
        urlParams.delete('error');
        const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
        window.history.replaceState({}, '', newUrl);
    }
    
    if (success) {
        showAlert(decodeURIComponent(success), 'success');
        // Limpar parâmetro da URL
        urlParams.delete('success');
        const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
        window.history.replaceState({}, '', newUrl);
    }
}

// Mostrar alerta
function showAlert(message, type = 'info') {
    const alertContainer = document.createElement('div');
    alertContainer.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertContainer.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    
    alertContainer.innerHTML = `
        <i class="bi bi-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alertContainer);
    
    // Auto-remove após 5 segundos
    setTimeout(() => {
        if (alertContainer.parentNode) {
            alertContainer.remove();
        }
    }, 5000);
}

// Função para copiar texto para clipboard
function copyToClipboard(text) {
    if (navigator.clipboard && window.isSecureContext) {
        // Usar Clipboard API moderna
        navigator.clipboard.writeText(text).then(() => {
            showAlert('Copiado para a área de transferência!', 'success');
        }).catch(() => {
            fallbackCopyToClipboard(text);
        });
    } else {
        // Fallback para navegadores antigos
        fallbackCopyToClipboard(text);
    }
}

function fallbackCopyToClipboard(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        document.execCommand('copy');
        showAlert('Copiado para a área de transferência!', 'success');
    } catch (err) {
        showAlert('Erro ao copiar texto', 'danger');
    }
    
    document.body.removeChild(textArea);
}

// Função para confirmar ações
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// Função para formatar bytes
function formatBytes(bytes, decimals = 2) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const dm = decimals < 0 ? 0 : decimals;
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];
    
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
}

// Função para debounce
function debounce(func, wait, immediate) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            timeout = null;
            if (!immediate) func(...args);
        };
        const callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func(...args);
    };
}

// Função para throttle
function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    }
}

// Função para validar formulários
function validateForm(form) {
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// Função para limpar formulários
function clearForm(form) {
    form.reset();
    form.querySelectorAll('.is-invalid').forEach(input => {
        input.classList.remove('is-invalid');
    });
}

// Função para fazer requisições AJAX
function ajaxRequest(url, options = {}) {
    const defaultOptions = {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        },
        credentials: 'same-origin'
    };
    
    const finalOptions = { ...defaultOptions, ...options };
    
    return fetch(url, finalOptions)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        });
}

// Função para mostrar loading
function showLoading(element) {
    element.classList.add('loading');
    element.disabled = true;
}

// Função para esconder loading
function hideLoading(element) {
    element.classList.remove('loading');
    element.disabled = false;
}

// Função para scroll suave
function smoothScrollTo(element, duration = 500) {
    const targetPosition = element.offsetTop;
    const startPosition = window.pageYOffset;
    const distance = targetPosition - startPosition;
    let startTime = null;
    
    function animation(currentTime) {
        if (startTime === null) startTime = currentTime;
        const timeElapsed = currentTime - startTime;
        const run = ease(timeElapsed, startPosition, distance, duration);
        window.scrollTo(0, run);
        if (timeElapsed < duration) requestAnimationFrame(animation);
    }
    
    function ease(t, b, c, d) {
        t /= d / 2;
        if (t < 1) return c / 2 * t * t + b;
        t--;
        return -c / 2 * (t * (t - 2) - 1) + b;
    }
    
    requestAnimationFrame(animation);
}

// Função para detectar dispositivo móvel
function isMobile() {
    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}

// Função para detectar tema escuro do sistema
function prefersDarkTheme() {
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
}

// Função para detectar conexão lenta
function isSlowConnection() {
    return navigator.connection && navigator.connection.effectiveType === 'slow-2g';
}

// Event listeners globais
document.addEventListener('click', function(e) {
    // Fechar dropdowns ao clicar fora
    if (!e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
            menu.classList.remove('show');
        });
    }
    
    // Fechar modais ao clicar no backdrop
    if (e.target.classList.contains('modal')) {
        const modal = bootstrap.Modal.getInstance(e.target);
        if (modal) {
            modal.hide();
        }
    }
});

// Interceptar links para mostrar loading
document.addEventListener('click', function(e) {
    if (e.target.matches('a[href^="/"]') && !e.target.matches('a[target="_blank"]')) {
        const link = e.target;
        if (!link.classList.contains('no-loading')) {
            showLoading(link);
        }
    }
});

// Interceptar formulários para validação
document.addEventListener('submit', function(e) {
    const form = e.target;
    if (form.classList.contains('needs-validation')) {
        if (!validateForm(form)) {
            e.preventDefault();
            e.stopPropagation();
        }
    }
});

// Função para inicializar todas as funcionalidades
function initApp() {
    console.log('File Manager inicializado com sucesso!');
    
    // Adicionar classe para dispositivos móveis
    if (isMobile()) {
        document.body.classList.add('mobile-device');
    }
    
    // Adicionar classe para conexões lentas
    if (isSlowConnection()) {
        document.body.classList.add('slow-connection');
    }
}

// Inicializar aplicação quando DOM estiver pronto
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}
