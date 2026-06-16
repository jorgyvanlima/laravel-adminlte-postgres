# 🚀 LNX-Zero: Laravel, PostgreSQL & AdminLTE v3 Docker Template

[![Laravel Version](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PostgreSQL Version](https://img.shields.io/badge/PostgreSQL-16-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)](https://www.postgresql.org)
[![AdminLTE Version](https://img.shields.io/badge/AdminLTE-v3.2-orange?style=for-the-badge&logo=adminlte&logoColor=white)](https://adminlte.io)
[![Docker Support](https://img.shields.io/badge/Docker-100%25-2496ED?style=for-the-badge&logo=docker&logoColor=white)](https://www.docker.com)

Este é um template **Full Stack** de nível profissional e pronto para uso, ideal como ponto de partida para qualquer nova aplicação. Ele unifica o framework backend **Laravel 12** (PHP 8.4), o banco de dados relacional **PostgreSQL 16**, o servidor de alta performance **Nginx**, e o consagrado painel administrativo **AdminLTE v3** integrado com **Vite 8** para compilação ágil de assets.

Tudo é orquestrado sob a stack Docker **`lnx-zero`**, garantindo um ambiente isolado, idêntico ao de produção e configurável com poucos comandos.

---

## 🛠️ Arquitetura da Stack (`lnx-zero`)

A infraestrutura é dividida em três serviços principais orquestrados via `docker-compose.yml`:

| Serviço | Nome do Container | Imagem Base | Descrição |
| :--- | :--- | :--- | :--- |
| **`app`** | `lnx-zero-app` | `php:8.4-fpm-alpine` | Container contendo o PHP 8.4, extensões necessárias (`pdo_pgsql`, `zip`, `gd`, etc.), Composer e Node.js/NPM para build de assets. |
| **`web`** | `lnx-zero-web` | `nginx:alpine` | Servidor Nginx que serve os arquivos públicos do Laravel e atua como proxy reverso para o container `app`. |
| **`db`** | `lnx-zero-db` | `postgres:16-alpine` | Banco de dados relacional PostgreSQL 16 com persistência de dados em volume Docker dedicado. |

---

## 🚦 Portas e URLs Locais

Para evitar conflitos com outros projetos locais ou bancos de dados em execução na máquina hospedeira, as portas externas foram customizadas:

* **Aplicação Web (Nginx)**: `http://localhost:8090`
* **Banco de Dados (PostgreSQL)**: `localhost:54321`

---

## 📦 Estrutura de Pastas de Infraestrutura

```text
d:/00Suporte/template/
├── docker/
│   ├── php/
│   │   ├── Dockerfile       # Definição da imagem PHP 8.4-FPM + Composer + Node.js
│   │   └── php.ini          # Configurações otimizadas de PHP para desenvolvimento
│   └── nginx/
│       └── default.conf     # Configurações de rotas e proxy reverso do Nginx
├── docker-compose.yml       # Orquestração de serviços da stack lnx-zero
└── [Arquivos do Laravel]
```

---

## 🚀 Como Executar o Projeto

Siga os passos abaixo para colocar o ambiente em execução do zero:

### 1. Clonar o Repositório e Acessar a Pasta
```bash
git clone https://github.com/jorgyvanlima/laravel-adminlte-postgres.git
cd laravel-adminlte-postgres
```

### 2. Configurar o Arquivo de Ambiente (`.env`)
Copie o arquivo `.env.example` para `.env`:
```bash
cp .env.example .env
```
> [!IMPORTANT]
> O arquivo `.env` já vem pré-configurado por padrão para apontar para os serviços Docker internos (host `db` e porta `5432` interna do container). Não altere as credenciais de banco de dados no `.env` a menos que altere as variáveis de ambiente equivalentes no `docker-compose.yml`.

### 3. Subir os Containers Docker
Inicie a criação das imagens e inicialização dos containers em segundo plano (detached mode):
```bash
docker compose up -d --build
```

### 4. Instalar Dependências do PHP (Composer)
Instale os pacotes e dependências backend do Laravel:
```bash
docker compose exec app composer install
```

### 5. Gerar a Chave da Aplicação
Gere a chave criptográfica única do Laravel:
```bash
docker compose exec app php artisan key:generate
```

### 6. Ajustar Permissões de Pastas
Para garantir que o servidor web possa ler e escrever nas pastas de cache e logs, conceda as devidas permissões:
```bash
docker compose exec app chmod -R 777 storage bootstrap/cache
```

### 7. Executar as Migrações do Banco de Dados
Crie as tabelas iniciais e a estrutura do banco PostgreSQL:
```bash
docker compose exec app php artisan migrate
```

### 8. Instalar e Compilar os Assets Frontend (Vite)
Instale as dependências do Node.js (AdminLTE, jQuery, Bootstrap, FontAwesome) e compile os assets para produção:
```bash
docker compose exec app npm install
docker compose exec app npm run build
```

Pronto! Agora a aplicação estará disponível em:
* **Página de Login**: [http://localhost:8090/login](http://localhost:8090/login)
* **Painel Principal**: [http://localhost:8090/dashboard](http://localhost:8090/dashboard)

---

## 🔐 Credenciais Padrão do Banco de Dados

As configurações de conexão no `.env` mapeiam diretamente para os parâmetros definidos no container do PostgreSQL:

* **Conexão**: `pgsql`
* **Host**: `db` (interno da rede Docker)
* **Porta Interna**: `5432` (mapeada para a porta `54321` do host físico)
* **Banco de Dados**: `laravel`
* **Usuário**: `postgres`
* **Senha**: `postgres`

---

## 🎨 Integração do AdminLTE v3 no Laravel

O AdminLTE v3 (baseado em Bootstrap 4 e jQuery) foi integrado usando a estrutura nativa de bundling do Laravel com o **Vite 8**:
* As dependências NPM (`admin-lte`, `bootstrap@4`, `jquery`, `popper.js`, `@fortawesome/fontawesome-free`) são instaladas localmente no container.
* Os arquivos principais são importados e empacotados em `resources/css/app.css` e `resources/js/app.js`.
* Foi criado um layout base reutilizável em `resources/views/layouts/admin.blade.php`, que inclui sidebar com navegação dinâmica, barra superior com notificações, rodapé e estrutura responsiva.
* Duas páginas exemplo já vêm prontas:
  1. **Dashboard (`dashboard.blade.php`)**: Uma visão geral do sistema com cards informativos e área de conteúdo.
  2. **Login (`auth/login.blade.php`)**: Página de autenticação limpa e moderna utilizando o design característico do AdminLTE.

---

## ⌨️ Comandos Úteis do Dia a Dia

Sempre execute comandos Artisan ou NPM através do container `app` da stack Docker:

### Rodar Migrações ou Criar Models
```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan make:model NomeDoModel -m
```

### Servidor de Desenvolvimento Frontend (Vite Hot-Reload)
Para desenvolver com hot-reload ativo nos estilos e scripts:
```bash
docker compose exec app npm run dev
```

### Limpar Caches da Aplicação
```bash
docker compose exec app php artisan optimize:clear
```

### Interagir com o Banco de Dados via CLI
Se precisar inspecionar o PostgreSQL diretamente por terminal:
```bash
docker compose exec db psql -U postgres -d laravel
```

### Desligar a Infraestrutura
Para parar e remover os containers e redes criadas pela stack:
```bash
docker compose down
```

---

## 📄 Licença

Este projeto é um software open-source sob a licença [MIT](https://opensource.org/licenses/MIT).
