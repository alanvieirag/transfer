# 📁 File Manager - Sistema de Gerenciamento de Arquivos

Um sistema web completo, seguro e profissional para gerenciamento e compartilhamento de arquivos, desenvolvido em PHP 8.x com foco em segurança e facilidade de manutenção.

## ✨ Características Principais

- 🔐 **Sistema de Autenticação Seguro** com hash de senhas e sessões protegidas
- 📤 **Upload de Arquivos** com drag & drop e validação de tipos MIME
- 🔗 **Compartilhamento Inteligente** com links únicos e opções de proteção
- 🛡️ **Proteção por Senha** para arquivos sensíveis
- ⏰ **Expiração de Links** configurável
- 📊 **Estatísticas Detalhadas** de downloads e visitantes
- 📱 **Interface Responsiva** com tema dark moderno
- 🚀 **Performance Otimizada** com PDO e prepared statements
- 🔒 **Segurança Avançada** contra ataques comuns

## 🛠️ Stack Tecnológica

- **Backend**: PHP 8.x
- **Banco de Dados**: SQLite 3
- **Frontend**: Bootstrap 5.3 + JavaScript ES6+
- **Ícones**: Bootstrap Icons
- **Autoloading**: Composer PSR-4
- **Segurança**: password_hash(), prepared statements, validação de entrada

## 📋 Requisitos do Sistema

- PHP 8.0 ou superior
- Extensões PHP: PDO, PDO_SQLite, JSON, Session
- Servidor web (Apache/Nginx)
- Composer (para dependências)

## 🚀 Instalação

### 1. Clone ou Baixe o Projeto

```bash
git clone [URL_DO_REPOSITORIO]
cd Sistema-PHP
```

### 2. Instale as Dependências

```bash
composer install
```

### 3. Configure o Servidor Web

#### Apache (.htaccess já configurado)
O arquivo `.htaccess` já está configurado para:
- Proteger a pasta `uploads/`
- Configurar URLs amigáveis
- Aplicar headers de segurança

#### Nginx
Adicione ao seu arquivo de configuração:

```nginx
location / {
    try_files $uri $uri/ /public/index.php?$query_string;
}

location /uploads/ {
    deny all;
    return 403;
}
```

### 4. Permissões de Arquivos

```bash
# No Windows (PowerShell como Administrador)
icacls "uploads" /grant "IUSR:(OI)(CI)F" /T
icacls "database" /grant "IUSR:(OI)(CI)F" /T

# No Linux/Mac
chmod 755 uploads/
chmod 755 database/
chmod 644 database/*.sqlite
```

### 5. Acesse a Aplicação

- URL: `http://localhost/Sistema-PHP/public/`
- Usuário padrão: `admin`
- Senha padrão: `admin123`

## 🔧 Configuração

### Configurações Principais

Edite `src/Core/Config.php` para personalizar:

```php
// Tamanho máximo de arquivo (padrão: 100MB)
const MAX_FILE_SIZE = 100 * 1024 * 1024;

// Tipos MIME permitidos
const ALLOWED_MIME_TYPES = [
    'application/pdf',
    'image/jpeg',
    // ... outros tipos
];

// Tempo de sessão (padrão: 1 hora)
const SESSION_LIFETIME = 3600;
```

### Banco de Dados

O sistema cria automaticamente:
- Tabela `users` para usuários
- Tabela `files` para arquivos
- Tabela `download_logs` para logs de download

## 📖 Uso da Aplicação

### 1. Login
- Acesse a aplicação
- Use as credenciais padrão ou crie um novo usuário

### 2. Dashboard
- Visualize estatísticas gerais
- Faça upload de arquivos via drag & drop
- Acompanhe downloads recentes

### 3. Gerenciamento de Arquivos
- Lista todos os arquivos
- Busca por nome
- Configuração de compartilhamento
- Exclusão segura

### 4. Compartilhamento
- Links únicos para cada arquivo
- Proteção por senha opcional
- Data de expiração configurável
- Regeneração de tokens

### 5. Downloads
- Sistema de download seguro
- Logs detalhados de acesso
- Validação de permissões
- Contadores de uso

## 🔒 Recursos de Segurança

### Autenticação
- Hash de senhas com `password_hash()`
- Regeneração de ID de sessão
- Timeout de sessão configurável
- Proteção contra session fixation

### Upload de Arquivos
- Validação de tipos MIME
- Limite de tamanho configurável
- Nomes de arquivo únicos e seguros
- Sanitização de entrada

### Banco de Dados
- Prepared statements (PDO)
- Validação de entrada
- Sanitização de dados
- Proteção contra SQL injection

### Servidor Web
- Proteção da pasta uploads
- Headers de segurança
- Prevenção de listagem de diretórios
- Configurações de segurança

## 📱 Interface Responsiva

- **Desktop**: Layout completo com todas as funcionalidades
- **Tablet**: Adaptação para telas médias
- **Mobile**: Interface otimizada para dispositivos móveis
- **Tema Dark**: Design moderno e profissional

## 🚀 Funcionalidades Avançadas

### Sistema de Logs
- Registro de todos os downloads
- IP e User-Agent dos visitantes
- Estatísticas por período
- Relatórios detalhados

### Performance
- Autoloading otimizado
- Queries SQL eficientes
- Cache de sessão
- Compressão de arquivos

### Manutenção
- Estrutura modular
- Código limpo e documentado
- Fácil extensão
- Padrões PSR

## 🐛 Solução de Problemas

### Erro de Permissão
```bash
# Verificar permissões
ls -la uploads/
ls -la database/

# Corrigir permissões
chmod 755 uploads/
chmod 644 database/*.sqlite
```

### Erro de Banco de Dados
- Verifique se o SQLite está habilitado
- Confirme permissões de escrita na pasta `database/`
- Verifique logs de erro do PHP

### Upload Não Funciona
- Verifique `upload_max_filesize` no php.ini
- Confirme permissões da pasta `uploads/`
- Verifique tipos MIME permitidos

## 🔄 Atualizações

### Backup Antes de Atualizar
```bash
# Backup do banco
cp database/database.sqlite database/backup_$(date +%Y%m%d_%H%M%S).sqlite

# Backup dos arquivos
cp -r uploads/ uploads_backup_$(date +%Y%m%d_%H%M%S)/
```

### Atualizar Código
```bash
git pull origin main
composer install
```

## 📞 Suporte

### Logs de Erro
- Verifique logs do servidor web
- Logs do PHP em `/var/log/php/`
- Logs de erro da aplicação

### Comunidade
- Issues no GitHub
- Documentação da API
- Exemplos de uso

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo `LICENSE` para mais detalhes.

## 🤝 Contribuições

Contribuições são bem-vindas! Por favor:

1. Fork o projeto
2. Crie uma branch para sua feature
3. Commit suas mudanças
4. Push para a branch
5. Abra um Pull Request

## 📊 Estatísticas do Projeto

- **Linhas de Código**: ~2000+
- **Arquivos**: 25+
- **Funcionalidades**: 15+
- **Testes de Segurança**: Implementados
- **Documentação**: 100% coberta

## 🎯 Roadmap

- [ ] API REST completa
- [ ] Sistema de notificações
- [ ] Backup automático
- [ ] Integração com serviços de nuvem
- [ ] App mobile nativo
- [ ] Sistema de plugins
- [ ] Multi-idioma
- [ ] Relatórios avançados

---

**Desenvolvido com ❤️ para a comunidade PHP**

*Sistema profissional, seguro e fácil de usar para gerenciamento de arquivos.*
