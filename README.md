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

### Cliente
- Cadastro e autenticação de usuários.
- Edição do perfil.
- Localização de barbearias.
- Visualização dos serviços disponíveis.
- Escolha de barbeiro e serviço.
- Entrada e acompanhamento da fila.
- Cancelamento da entrada na fila.
- Avaliação de barbearias.

### Barbeiro
- Cadastro e gerenciamento da barbearia.
- Atualização de informações e foto da barbearia.
- Cadastro e gerenciamento de serviços.
- Gerenciamento de equipe e convites.
- Controle de expediente.
- Gerenciamento da fila de atendimento.
- Início, finalização e passagem de clientes.
- Visualização de avaliações recebidas.

## Tecnologias utilizadas

- PHP
- Laravel
- MySQL
- HTML5
- CSS3
- JavaScript
- Tailwind CSS
- Blade
- Vite
- Git e GitHub

## Requisitos

Antes de instalar o projeto, é necessário ter:

- PHP 8.3 ou superior.
- Composer.
- Node.js e npm.
- MySQL.
- Git.
- Navegador atualizado.

---

# Instalação no Windows

## 1. Preparar o ambiente

Instale o [Laragon](https://laragon.org/download/).

Após a instalação, abra o Laragon e clique em **Start All** para iniciar os serviços necessários.

## 2. Clonar o repositório

Abra o terminal e execute:

```bash
cd C:\laragon\www
git clone https://github.com/brunoaugusto6567/BarberPro.git
```

Entre na pasta do projeto:

```bash
cd C:\laragon\www\BarberPro
```

## 3. Instalar as dependências

Execute:

```bash
composer install
npm install
```

## 4. Configurar o arquivo .env

Crie o arquivo `.env` a partir do exemplo:

```powershell
Copy-Item .env.example .env
```

Abra o arquivo `.env` e configure:

```env
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=barberpro
DB_USERNAME=root
DB_PASSWORD=
```

## 5. Criar o banco de dados

Abra o MySQL pelo Laragon ou por outro gerenciador e execute:

```sql
CREATE DATABASE barberpro;
```

## 6. Gerar a chave e executar as migrations

No terminal:

```bash
php artisan key:generate
php artisan migrate
```

Crie o link de armazenamento:

```bash
php artisan storage:link
```

## 7. Configuração das imagens

As imagens enviadas pelo sistema são armazenadas em:

```text
storage/app/public/barbershops
storage/app/public/services
```

O acesso público é realizado através do link:

```text
public/storage
```

Para conferir se o link foi criado corretamente, execute no PowerShell:

```powershell
Get-Item public/storage
```

Caso o link não exista, execute novamente:

```bash
php artisan storage:link
```

## 8. Executar o projeto

Abra dois terminais dentro da pasta do projeto.

**Terminal 1:**

```bash
php artisan serve
```

**Terminal 2:**

```bash
npm run dev
```

Acesse pelo navegador:

```text
http://127.0.0.1:8000
```

---

# Instalação no Linux (Ubuntu)

## 1. Preparar o ambiente

Atualize os pacotes:

```bash
sudo apt update
```

Instale as dependências:

```bash
sudo apt install apache2 mysql-server git composer php php-cli php-mysql php-mbstring php-xml php-curl php-zip php-bcmath unzip
```

Instale também o Node.js e o npm, caso ainda não estejam instalados.

## 2. Clonar o repositório

Execute:

```bash
git clone https://github.com/brunoaugusto6567/BarberPro.git
```

Entre na pasta:

```bash
cd BarberPro
```

## 3. Instalar as dependências

Execute:

```bash
composer install
npm install
```

## 4. Configurar o arquivo .env

Crie o arquivo:

```bash
cp .env.example .env
```

Abra o arquivo `.env`:

```bash
nano .env
```

Configure as informações do banco de dados:

```env
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=barberpro
DB_USERNAME=root
DB_PASSWORD=
```

Salve o arquivo após realizar as alterações.

## 5. Criar o banco de dados

Acesse o MySQL:

```bash
sudo mysql
```

Crie o banco:

```sql
CREATE DATABASE barberpro;
EXIT;
```

Caso utilize outro usuário ou senha no MySQL, atualize as informações correspondentes no `.env`.

## 6. Gerar a chave e executar as migrations

Execute:

```bash
php artisan key:generate
php artisan migrate
```

Crie o link de armazenamento:

```bash
php artisan storage:link
```

Configure as permissões necessárias:

```bash
sudo chown -R $USER:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

## 7. Configuração das imagens

As imagens enviadas pelo sistema são armazenadas em:

```text
storage/app/public/barbershops
storage/app/public/services
```

O acesso público é realizado através do link:

```text
public/storage
```

Para verificar se o link foi criado corretamente:

```bash
ls -l public/storage
```

Caso o link não exista, execute:

```bash
php artisan storage:link
```

## 8. Executar o projeto

Abra dois terminais dentro da pasta do projeto.

**Terminal 1:**

```bash
php artisan serve
```

**Terminal 2:**

```bash
npm run dev
```

Acesse pelo navegador:

```text
http://localhost:8000
```

---

# Solução de problemas

## 1. Imagens da barbearia ou dos serviços não aparecem

Verifique se o link de armazenamento existe:

**Windows:**

```bash
php artisan storage:link
```

**Linux:**

```bash
php artisan storage:link
```

Confira se as imagens estão nas pastas:

```text
storage/app/public/barbershops
storage/app/public/services
```

No Linux, caso necessário, ajuste as permissões:

```bash
sudo chown -R $USER:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

## 2. Erro nas rotas da fila do barbeiro

Caso apareça um erro como:

```text
Call to undefined method App\Http\Controllers\BarberQueueController::startService()
```

Isso significa que as rotas estão chamando métodos que não existem no controlador.

A correção é a mesma para Windows e Linux.

1. Abra o arquivo `routes/web.php`.
2. Localize a seção de rotas da fila do barbeiro.
3. Confira se os métodos utilizados são `index`, `start`, `finish` e `skip`.

As rotas devem estar assim:

```php
// Fila do barbeiro
Route::middleware(['auth', 'role:barber'])->group(function () {
    Route::get('/barbeiro/fila', [BarberQueueController::class, 'index'])
        ->name('barber.queue.index');

    Route::post('/barbeiro/fila/iniciar-atendimento', [BarberQueueController::class, 'start'])
        ->name('barber.queue.start');

    Route::post('/barbeiro/fila/finalizar-atendimento', [BarberQueueController::class, 'finish'])
        ->name('barber.queue.finish');

    Route::post('/barbeiro/fila/passar-cliente', [BarberQueueController::class, 'skip'])
        ->name('barber.queue.skip');
});
```

Após corrigir, execute:

```bash
php artisan optimize:clear
```

**Observação:** Essa correção deve ser aplicada nos dois ambientes, pois o controlador e suas rotas fazem parte do código da aplicação, independentemente do sistema operacional.

## 3. Erro de conexão com o banco de dados

Verifique se o MySQL está em execução e se as configurações do arquivo `.env` estão corretas:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=barberpro
DB_USERNAME=root
DB_PASSWORD=
```

Confirme também se o banco de dados `barberpro` foi criado.

Caso tenha alterado o `.env`, execute:

```bash
php artisan optimize:clear
```

---

# Considerações finais

O BarberPro foi desenvolvido como projeto acadêmico com o objetivo de facilitar o gerenciamento de barbearias, serviços, equipes e filas de atendimento.

O projeto utiliza Laravel e pode ser executado localmente tanto em ambientes Windows quanto Linux.

## Repositório

GitHub: https://github.com/brunoaugusto6567/BarberPro