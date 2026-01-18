## Dependencias

1. PHP: 8>
2. NodeJS: 22>

# 🚀 Guia de Instalação e Configuração do Projeto

Siga os passos abaixo para configurar o ambiente de desenvolvimento e habilitar a autenticação via **Laravel Passport**.

---

### 1. Instalar Dependências do PHP
Instale todas as bibliotecas do framework através do script setup no composer.json:
```bash
composer setup
```

### 2. inserir secrets no .env 
```bash
PASSPORT_PRIVATE_KEY="-----BEGIN RSA PRIVATE KEY-----
<private key here>
-----END RSA PRIVATE KEY-----"

PASSPORT_PUBLIC_KEY="-----BEGIN PUBLIC KEY-----
<public key here>
-----END PUBLIC KEY-----"
```