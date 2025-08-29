# 🚀 Guia de Instalação - Windows

## 📋 Pré-requisitos

### 1. Instalar PHP 8.0+
- Baixe o PHP para Windows em: https://windows.php.net/download/
- Extraia para `C:\php\`
- Adicione `C:\php\` ao PATH do sistema
- Copie `php.ini-development` para `php.ini`
- Habilite as extensões necessárias no `php.ini`:
  ```ini
  extension=pdo
  extension=pdo_sqlite
  extension=sqlite3
  extension=json
  extension=session
  ```

### 2. Instalar Composer
- Baixe o instalador em: https://getcomposer.org/download/
- Execute o arquivo baixado
- Siga as instruções do instalador

### 3. Servidor Web
- **XAMPP** (recomendado para desenvolvimento): https://www.apachefriends.org/
- **WAMP**: https://www.wampserver.com/
- **Laragon**: https://laragon.org/

## 🔧 Instalação da Aplicação

### 1. Clone/Baixe o Projeto
```bash
# Se tiver Git instalado
git clone [URL_DO_REPOSITORIO]
cd Sistema-PHP

# Ou baixe e extraia o ZIP
```

### 2. Instale as Dependências
```bash
composer install
```

### 3. Configure o Servidor Web

#### XAMPP
1. Copie a pasta do projeto para `C:\xampp\htdocs\`
2. Acesse: `http://localhost/Sistema-PHP/public/`

#### WAMP
1. Copie a pasta do projeto para `C:\wamp64\www\`
2. Acesse: `http://localhost/Sistema-PHP/public/`

#### Laragon
1. Copie a pasta do projeto para `C:\laragon\www\`
2. Acesse: `http://sistema-php.test/` (se configurado)

### 4. Permissões de Arquivos (PowerShell como Administrador)
```powershell
# Navegar para a pasta do projeto
cd "C:\xampp\htdocs\Sistema-PHP"

# Dar permissões para o usuário do servidor web
icacls "uploads" /grant "IUSR:(OI)(CI)F" /T
icacls "database" /grant "IUSR:(OI)(CI)F" /T
```

### 5. Teste a Aplicação
- URL: `http://localhost/Sistema-PHP/public/`
- Usuário: `admin`
- Senha: `admin123`

## 🐛 Solução de Problemas Comuns

### Erro: "Composer não é reconhecido"
- Reinstale o Composer
- Reinicie o PowerShell/CMD
- Verifique se está no PATH

### Erro: "PDO não encontrado"
- Verifique se `extension=pdo` está habilitado no `php.ini`
- Reinicie o servidor web

### Erro: "Permissão negada"
- Execute o PowerShell como Administrador
- Use os comandos `icacls` fornecidos acima

### Erro: "Página não encontrada"
- Verifique se o mod_rewrite está habilitado no Apache
- Confirme se o arquivo `.htaccess` está na pasta `public/`

### Erro: "Upload falhou"
- Verifique `upload_max_filesize` no `php.ini`
- Confirme permissões da pasta `uploads/`

## 🔒 Configurações de Segurança

### 1. Alterar Senha Padrão
Após o primeiro login, altere a senha do usuário admin:
1. Faça login como `admin`
2. Clique no nome do usuário no canto superior direito
3. Selecione "Alterar Senha"
4. Defina uma nova senha forte

### 2. Configurar HTTPS (Produção)
- Obtenha um certificado SSL
- Configure o servidor web para HTTPS
- Altere `session.cookie_secure = 1` no `php.ini`

### 3. Backup Regular
- Configure backup automático da pasta `database/`
- Faça backup da pasta `uploads/`
- Use ferramentas como Robocopy ou scripts PowerShell

## 📱 Teste em Dispositivos Móveis

### 1. Descobrir IP Local
```cmd
ipconfig
```
Procure por "IPv4 Address" na sua rede local.

### 2. Acessar de Outros Dispositivos
- **Celular/Tablet**: `http://[SEU_IP]/Sistema-PHP/public/`
- **Outro PC**: `http://[SEU_IP]/Sistema-PHP/public/`

### 3. Configurar Firewall
- Permita conexões na porta 80 (HTTP)
- Configure exceções para o servidor web

## 🚀 Otimizações para Produção

### 1. PHP
```ini
; php.ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=4000
opcache.revalidate_freq=2
```

### 2. Apache
```apache
# httpd.conf
EnableSendfile On
EnableMMAP On
```

### 3. Cache
- Configure cache de arquivos estáticos
- Use CDN para recursos externos
- Implemente cache de banco de dados

## 📞 Suporte

### Logs de Erro
- **PHP**: `C:\xampp\php\logs\php_error_log`
- **Apache**: `C:\xampp\apache\logs\error.log`
- **Aplicação**: Verifique o console do navegador

### Comandos Úteis
```bash
# Verificar versão do PHP
php -v

# Verificar extensões instaladas
php -m

# Verificar configurações
php -i | findstr "upload_max_filesize"
```

### Recursos Adicionais
- [Documentação PHP](https://www.php.net/docs.php)
- [Documentação SQLite](https://www.sqlite.org/docs.html)
- [Bootstrap 5.3](https://getbootstrap.com/docs/5.3/)

---

**🎯 Sistema pronto para uso em desenvolvimento e produção!**

*Siga estas instruções passo a passo para uma instalação bem-sucedida.*
