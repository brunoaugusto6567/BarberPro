# BarberPro

Sistema web de gerenciamento de barbearias desenvolvido como projeto acadêmico utilizando o framework Laravel.

A aplicação permite que barbearias gerenciem seus serviços, barbeiros e filas de atendimento, enquanto os clientes podem localizar estabelecimentos, escolher um barbeiro e acompanhar sua posição na fila.

## Identificação do Projeto

**Projeto:** BarberPro

**Integrantes:**
- Bruno Perdomo — Nº 06
- Francisco Kauê — Nº 17

**Ambientes de desenvolvimento:** Windows e Linux

**Execução:** Servidor local

## Funcionalidades

### Área do Cliente

- Cadastro e autenticação de usuários.
- Edição das informações do perfil.
- Consulta de barbearias disponíveis.
- Visualização de informações dos estabelecimentos.
- Escolha de barbeiros com expediente ativo.
- Visualização dos serviços disponíveis.
- Entrada na fila de atendimento.
- Acompanhamento da posição na fila.
- Cancelamento da participação na fila.
- Avaliação do atendimento realizado.

### Área do Barbeiro

- Cadastro e gerenciamento de barbearia.
- Edição das informações do estabelecimento.
- Cadastro, edição e gerenciamento de serviços.
- Gerenciamento de equipe.
- Envio e recebimento de convites para participar de uma barbearia.
- Início, pausa, retomada e encerramento do expediente.
- Gerenciamento da fila de atendimento.
- Organização da ordem dos clientes.
- Finalização de atendimentos.
- Consulta às avaliações recebidas.

## Tecnologias Utilizadas

- **PHP:** Linguagem de programação.
- **Laravel:** Framework utilizado na estruturação da aplicação.
- **MySQL:** Sistema de gerenciamento de banco de dados.
- **HTML5:** Estruturação das páginas.
- **CSS3:** Estilização da interface.
- **JavaScript:** Recursos de interação.
- **Tailwind CSS:** Framework CSS.
- **Blade:** Sistema de templates do Laravel.
- **Vite:** Compilação dos recursos visuais.
- **Git e GitHub:** Controle de versão e armazenamento do código-fonte.

## Requisitos para Instalação

- PHP 8.3 ou superior.
- Composer.
- Node.js e npm.
- MySQL.
- Git.
- Navegador atualizado.

---

# Instalação e Execução

## Windows

No Windows, recomenda-se utilizar o Laragon para configurar o ambiente de desenvolvimento.

### 1. Instalar e iniciar o ambiente

Instale e abra o Laragon.

Clique em **Start All** para iniciar os serviços Apache e MySQL.

### 2. Clonar o repositório

Abra o terminal e execute:

```bash
cd C:\laragon\www
git clone https://github.com/brunoaugusto6567/BarberPro.git
```

### 3. Acessar a pasta do projeto

```bash
cd C:\laragon\www\BarberPro
```

### 4. Instalar as dependências

```bash
composer install
npm install
```

### 5. Configurar o ambiente

Crie o arquivo `.env`:

```powershell
Copy-Item .env.example .env
```

Configure as informações no arquivo `.env`:

```env
APP_NAME=BarberPro
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=barberpro
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Criar o banco de dados

Acesse o MySQL pelo Laragon e execute:

```sql
CREATE DATABASE barberpro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 7. Preparar a aplicação

Execute:

```bash
php artisan key:generate
php artisan migrate
php artisan storage:link
```

### 8. Executar a aplicação

Abra dois terminais na pasta do projeto.

No primeiro terminal:

```bash
php artisan serve
```

No segundo terminal:

```bash
npm run dev
```

Acesse pelo navegador:

[http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## Linux

No Linux, a aplicação será executada localmente utilizando o servidor de desenvolvimento do Laravel.

### 1. Instalar os requisitos

Em distribuições baseadas no Ubuntu, execute:

```bash
sudo apt update
sudo apt install apache2 mysql-server git composer php php-cli php-mysql php-mbstring php-xml php-curl php-zip php-bcmath unzip
```

Instale também o Node.js e o npm, caso ainda não estejam disponíveis.

### 2. Clonar o repositório

```bash
git clone https://github.com/brunoaugusto6567/BarberPro.git
```

### 3. Acessar a pasta do projeto

```bash
cd BarberPro
```

### 4. Instalar as dependências

```bash
composer install
npm install
```

### 5. Configurar o ambiente

Crie o arquivo `.env`:

```bash
cp .env.example .env
```

Configure as informações no arquivo `.env`:

```env
APP_NAME=BarberPro
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=barberpro
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Criar o banco de dados

Acesse o MySQL:

```bash
sudo mysql
```

Execute:

```sql
CREATE DATABASE barberpro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### 7. Preparar a aplicação

Execute:

```bash
php artisan key:generate
php artisan migrate
php artisan storage:link
```

Configure as permissões necessárias:

```bash
sudo chown -R $USER:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### 8. Executar a aplicação

Abra dois terminais na pasta do projeto.

No primeiro terminal:

```bash
php artisan serve
```

No segundo terminal:

```bash
npm run dev
```

Acesse pelo navegador:

[http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## Considerações Finais

O BarberPro foi desenvolvido com o objetivo de aplicar conhecimentos de desenvolvimento web, programação com PHP, utilização do framework Laravel e gerenciamento de banco de dados.

O projeto também permite praticar conceitos de autenticação, controle de acesso, operações de cadastro, edição e exclusão de informações, gerenciamento de equipes e organização de filas de atendimento.

## Repositório

O código-fonte do projeto está disponível publicamente no GitHub:

[https://github.com/brunoaugusto6567/BarberPro](https://github.com/brunoaugusto6567/BarberPro)