# BarberPro

Sistema web de gerenciamento de barbearias desenvolvido como projeto acadêmico utilizando o framework Laravel.

A aplicação permite que barbearias gerenciem seus serviços, barbeiros e filas de atendimento, enquanto os clientes podem localizar estabelecimentos, escolher um barbeiro e acompanhar sua posição na fila.

## Identificação do Projeto

**Projeto:** BarberPro

**Integrantes:**
- Bruno Perdomo — Nº 06
- Francisco Kauê — Nº 17

**Ambiente de desenvolvimento:** Windows e Linux

**Execução:** Servidor local com Apache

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

- **PHP:** Linguagem de programação utilizada no desenvolvimento.
- **Laravel:** Framework utilizado na estruturação da aplicação.
- **MySQL:** Sistema de gerenciamento de banco de dados.
- **HTML5:** Estruturação das páginas.
- **CSS3:** Estilização da interface.
- **JavaScript:** Recursos de interação da aplicação.
- **Tailwind CSS:** Framework CSS utilizado na interface.
- **Blade:** Sistema de templates do Laravel.
- **Vite:** Ferramenta de compilação dos recursos visuais.
- **Git e GitHub:** Controle de versão e armazenamento do código-fonte.

## Requisitos para Instalação

Antes de instalar o projeto, verifique se a máquina possui:

- Sistema operacional Windows ou Linux.
- PHP 8.3 ou superior.
- Composer.
- Node.js e npm.
- MySQL.
- Apache.
- Git.
- Navegador atualizado.

No Windows, recomenda-se utilizar o Laragon para configurar o ambiente de desenvolvimento.

## Instalação e Execução

### 1. Clonar o repositório

```bash
git clone https://github.com/brunoaugusto6567/BarberPro.git
```

### 2. Acessar a pasta do projeto

No Windows:

```powershell
cd C:\laragon\www\BarberPro
```

No Linux:

```bash
cd BarberPro
```

### 3. Instalar as dependências

```bash
composer install
npm install
```

### 4. Configurar o ambiente

Crie o arquivo `.env`.

No Windows:

```powershell
Copy-Item .env.example .env
```

No Linux:

```bash
cp .env.example .env
```

Configure as informações do ambiente:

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

### 5. Criar o banco de dados

Acesse o MySQL e execute:

```sql
CREATE DATABASE barberpro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Preparar a aplicação

Execute os comandos:

```bash
php artisan key:generate
php artisan migrate
php artisan storage:link
```

### 7. Configurar o Apache no Windows com Laragon

Instale e abra o Laragon.

Clique em **Start All** para iniciar os serviços Apache e MySQL.

O projeto deve estar dentro da pasta:

```text
C:\laragon\www\BarberPro
```

Configure o Apache para utilizar como diretório público:

```text
C:/laragon/www/BarberPro/public
```

Exemplo de VirtualHost:

```apache
<VirtualHost *:80>
    ServerName barberpro.test
    DocumentRoot "C:/laragon/www/BarberPro/public"

    <Directory "C:/laragon/www/BarberPro/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Reinicie os serviços do Laragon e acesse:

```text
http://barberpro.test
```

### 8. Configurar o Apache no Linux

Crie o arquivo de configuração:

```bash
sudo nano /etc/apache2/sites-available/barberpro.conf
```

Adicione:

```apache
<VirtualHost *:80>
    ServerName barberpro.local
    DocumentRoot /var/www/BarberPro/public

    <Directory /var/www/BarberPro/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/barberpro-error.log
    CustomLog ${APACHE_LOG_DIR}/barberpro-access.log combined
</VirtualHost>
```

Ative o módulo de reescrita e o site:

```bash
sudo a2enmod rewrite
sudo a2ensite barberpro.conf
sudo systemctl restart apache2
```

Adicione ao arquivo `/etc/hosts`:

```text
127.0.0.1 barberpro.local
```

Configure as permissões necessárias:

```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

Acesse:

```text
http://barberpro.local
```

### 9. Compilar os recursos visuais

```bash
npm run build
```

### 10. Executar em ambiente de desenvolvimento

Em um terminal, execute:

```bash
php artisan serve
```

Em outro terminal, execute:

```bash
npm run dev
```

A aplicação ficará disponível em:

```text
http://127.0.0.1:8000
```

## Repositório

O código-fonte do projeto está disponível publicamente no GitHub:

https://github.com/brunoaugusto6567/BarberPro

## Considerações Finais

O BarberPro foi desenvolvido com o objetivo de aplicar conhecimentos de desenvolvimento web, programação com PHP, utilização do framework Laravel e gerenciamento de banco de dados.

O projeto também permite praticar conceitos de autenticação, controle de acesso, operações de cadastro, edição e exclusão de informações, gerenciamento de equipes e organização de filas de atendimento.