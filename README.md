# 🚀 LNX-Zero: Template Docker Seguro de Alta Performance (Laravel, Postgres, PgBouncer, Nginx e AdminLTE)

[![Laravel Version](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PostgreSQL Version](https://img.shields.io/badge/PostgreSQL-16-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)](https://www.postgresql.org)
[![PgBouncer](https://img.shields.io/badge/PgBouncer-Pooler-green?style=for-the-badge&logo=postgresql&logoColor=white)](https://www.pgbouncer.org)
[![AdminLTE Version](https://img.shields.io/badge/AdminLTE-v4-orange?style=for-the-badge&logo=adminlte&logoColor=white)](https://adminlte.io)
[![Docker Support](https://img.shields.io/badge/Docker-100%25-2496ED?style=for-the-badge&logo=docker&logoColor=white)](https://www.docker.com)

Este é um template **Full Stack** de nível profissional e padrão-ouro, projetado com foco estrito em **segurança avançada, performance e escalabilidade**. Ele combina o framework **Laravel 13** (PHP 8.4), banco de dados relacional **PostgreSQL 16**, pool de conexões **PgBouncer**, proxy reverso e terminador SSL **Nginx**, controle de acesso granular **Spatie Permissions (RBAC)** e o painel administrativo **AdminLTE v4** integrado com **Vite** para compilação ágil de assets.

Toda a infraestrutura é orquestrada através do Docker, garantindo um ambiente isolado, robusto e idêntico ao de produção.

---

## 🔒 Ecossistema e Recursos de Segurança (Foco em Defesa)

Este projeto foi fortalecido contra as principais ameaças de segurança web (OWASP Top 10):

### 1. Prevenção de Ataques XSS (Cross-Site Scripting)
* **Middleware Global `SanitizeInput`**: Limpa recursivamente todos os dados recebidos via requisição HTTP (`GET`, `POST`, `PUT`, `PATCH`), removendo tags HTML indesejadas (`strip_tags`) e neutralizando caracteres especiais (`htmlspecialchars`), impedindo o armazenamento ou exibição de payloads maliciosos.
* **Escaping de Saída**: Utilização sistemática da sintaxe de exibição segura do Blade (`{{ $data }}`) que aplica sanitização automática antes da renderização.

### 2. Prevenção contra Ataques de Força Bruta
* **Rate Limiting no Login (Laravel Breeze)**: Proteção nativa no endpoint `/login` baseada em limites de tentativas (Throttling). Bloqueia temporariamente o IP do atacante após tentativas falhas sucessivas.
* **Sessões Criptografadas**: As sessões do usuário são protegidas por criptografia forte no banco de dados e cookies definidos como `Secure` e `HttpOnly`.

### 3. Isolamento de Rede e Proteção do Banco de Dados
* **Rede Interna Docker Isolada**: O contêiner do PostgreSQL (`lnx-zero-db`) e do PgBouncer (`lnx-zero-bouncer`) rodam em uma subrede interna isolada (`lnx-zero-network`). **Nenhuma porta do banco de dados é exposta para o host físico**. O Laravel se comunica com o banco usando conexões internas privadas através do PgBouncer.
* **Pool de Conexões PgBouncer**: Protege o PostgreSQL contra o esgotamento de memória por excesso de conexões órfãs ou ataques de Negação de Serviço (DoS) voltados ao banco.

### 4. Endurecimento do Servidor Web (Nginx e PHP)
* **SSL/TLS Nativo**: Configuração completa HTTPS (porta `8443` local) utilizando criptografia moderna (TLS v1.2/v1.3) para proteger dados em trânsito.
* **Ocultação de Assinaturas (Versões)**: Nginx configurado com `server_tokens off;` e PHP com `expose_php = Off` para impedir a exposição das versões do servidor físico e do interpretador para agentes externos.
* **Cabeçalhos de Segurança Rígidos**:
  * `Content-Security-Policy (CSP)`: Impede a execução de scripts maliciosos injetados e limita o carregamento de fontes e mídias a origens autorizadas.
  * `X-Frame-Options (SAMEORIGIN)`: Proteção contra ataques de Clickjacking.
  * `X-Content-Type-Options (nosniff)`: Impede farejamento (sniffing) de MIME-types.
  * `Referrer-Policy` e `Permissions-Policy`.

### 5. Bloqueio de Scanners e Ataques via Host (Fail2Ban)
* **Integração com Fail2Ban**: Mapeamento dos logs de acesso do Nginx para monitoramento em tempo real no servidor hospedeiro. Scripts maliciosos ou crawlers varrendo diretórios sensíveis (como `.env`, `/wp-admin`, `/setup.php`) são banidos diretamente nas regras de firewall (`iptables` do host).

### 6. Auditoria de Segurança e Qualidade de Código (CI/CD)
* **Larastan (PHPStan)**: Análise estática de código configurada no nível 5 para evitar brechas geradas por tipagem fraca ou lógica inconsistente.
* **Composer Audit**: Varredura automática das dependências do PHP no `composer.lock` contra CVEs conhecidas antes do build.
* **Workflow GitHub Actions com TruffleHog**: Scanner automático executado no pipeline para impedir o vazamento acidental de chaves de API, credenciais ou segredos no histórico de commits do Git.

---

## 🛠️ Arquitetura da Stack (`lnx-zero`)

A infraestrutura é dividida nos seguintes serviços principais orquestrados via `docker-compose.yml`:

| Serviço | Nome do Container | Imagem Base | Descrição |
| :--- | :--- | :--- | :--- |
| **`app`** | `lnx-zero-app` | `php:8.4-fpm-alpine` | Container PHP 8.4-FPM otimizado com Composer, Node.js e extensões PostgreSQL. |
| **`web`** | `lnx-zero-web` | `nginx:alpine` | Servidor Nginx atuando como Proxy Reverso e Terminador SSL. |
| **`pgbouncer`**| `lnx-zero-bouncer`| `edoburu/pgbouncer` | Pooler de conexão PostgreSQL para otimizar conexões e proteger a CPU do banco. |
| **`db`** | `lnx-zero-db` | `postgres:16-alpine` | Banco de dados PostgreSQL 16 interno e protegido contra acessos externos. |

---

## 🚦 Portas e URLs Locais

As portas de desenvolvimento local são mapeadas da seguinte forma:

* **Aplicação HTTPS**: `https://localhost:8443` (Redirecionamento automático a partir da porta `http://localhost:8090`).
* **Banco de Dados (Postgres)**: Fechado para acesso externo direto. Mapeado apenas internamente para maior segurança.

---

## 🚀 Como Executar o Projeto

Siga os passos abaixo para subir a aplicação em minutos:

### 1. Configurar o Arquivo de Ambiente (`.env`)
Copie o arquivo `.env` a partir do template pré-configurado:
```bash
cp .env.example .env
```

### 2. Gerar os Certificados SSL Autoassinados para Desenvolvimento
Execute o script incluído para gerar as chaves SSL na pasta do Nginx:
```bash
./docker/nginx/generate-ssl.sh
```

### 3. Subir a Stack Docker
Inicie os contêineres em segundo plano:
```bash
docker compose up -d --build
```

### 4. Instalar Dependências do PHP (Composer)
```bash
docker compose exec app composer install
```

### 5. Gerar a Chave da Aplicação Laravel
```bash
docker compose exec app php artisan key:generate
```

### 6. Executar Migrações e Alimentar o Banco de Dados (Seeders)
Cria as tabelas do sistema, do Spatie Permissions e popula com os usuários e papéis de acesso:
```bash
docker compose exec app php artisan migrate:fresh --seed
```

### 7. Instalar e Compilar Assets Frontend (Vite)
```bash
docker compose exec app npm install --legacy-peer-deps
docker compose exec app npm run build
```

Pronto! Acesse a aplicação de forma segura em: **[https://localhost:8443/login](https://localhost:8443/login)**

---

## 👥 Papéis e Acesso Padrão (RBAC)

O banco de dados vem pré-populado com os seguintes usuários para testes do Controle de Acesso Baseado em Regras (RBAC):

| Usuário | Senha | Função / Papel | Permissões associadas |
| :--- | :--- | :--- | :--- |
| **`admin@lnxzero.dev`** | `password` | **Admin** | Permissão total de sistema (`manage stack`, `manage users`, etc.) |
| **`manager@lnxzero.dev`**| `password` | **Manager** | Acesso ao dashboard e edição de artigos (`view dashboard`, `edit articles`) |
| **`seller@lnxzero.dev`** | `password` | **Seller** | Acesso exclusivo ao dashboard comum (`view dashboard`) |

---

## ⚔️ Integrando o Fail2Ban (No Servidor Hospedeiro)

Para habilitar o bloqueio de IPs maliciosos no servidor de produção, configure o Fail2Ban no seu host Linux da seguinte maneira:

1. **Copiar o Filtro**: Copie o arquivo `docker/fail2ban/nginx-badbots.conf` para `/etc/fail2ban/filter.d/nginx-badbots-zero.conf`.
2. **Copiar o Jail**: Copie o arquivo `docker/fail2ban/jail.local` para `/etc/fail2ban/jail.d/nginx-lnx-zero.local`.
3. **Mapeamento de Logs**: Certifique-se de que a variável `logpath` no arquivo `nginx-lnx-zero.local` aponta para o arquivo de log de acesso do Nginx mapeado no seu host físico (ex: `/var/lib/docker/volumes/.../_data/access.log` ou logs gravados diretamente).
4. **Reiniciar o Fail2Ban**:
```bash
sudo systemctl restart fail2ban
sudo fail2ban-client status nginx-badbots-zero
```

---

## ⌨️ Comandos Úteis do Dia a Dia

Sempre execute os comandos internos a partir do container `app`:

### Executar Análise Estática (Larastan)
```bash
docker compose exec app composer analyse
```

### Executar Auditoria de Vulnerabilidades
```bash
docker compose exec app composer security-check
```

### Executar Testes Automatizados
```bash
docker compose exec app php artisan test
```

### Servidor de Desenvolvimento Frontend (Hot-Reload)
```bash
docker compose exec app npm run dev
```

---

## 📄 Licença

Este projeto é um software open-source sob a licença [MIT](https://opensource.org/licenses/MIT).
