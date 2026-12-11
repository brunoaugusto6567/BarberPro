# 💈 BarberPro

**Gestão • Fila • Estilo**

## 📌 Sobre o Projeto

O **BarberPro** é um sistema web desenvolvido para facilitar o gerenciamento de barbearias e organizar o atendimento de clientes.

A plataforma conecta clientes e barbeiros, permitindo consultar estabelecimentos, visualizar profissionais, acompanhar filas de atendimento e gerenciar os serviços oferecidos.

### Principais funcionalidades

#### 👤 Clientes
- Cadastro e login.
- Edição do perfil.
- Busca por barbearias disponíveis na região.
- Visualização dos profissionais e serviços.
- Entrada na fila de atendimento.
- Acompanhamento da posição na fila.
- Avaliação do atendimento após sua conclusão.

#### ✂️ Barbeiros
- Cadastro e gerenciamento da barbearia.
- Personalização das informações do estabelecimento.
- Cadastro e gerenciamento de serviços.
- Gerenciamento da equipe de profissionais.
- Envio e recebimento de convites.
- Controle de horários e turnos de trabalho.
- Gerenciamento da fila de atendimento.
- Pausa e encerramento do expediente.
- Visualização das avaliações recebidas.

## 👥 Integrantes

- **Bruno Perdomo** — Nº 06
- **Francisco Kauê** — Nº 17

## 🛠️ Tecnologias Utilizadas

| Tecnologia | Utilização |
|---|---|
| PHP 8.3 | Linguagem de programação |
| Laravel 13 | Framework backend |
| MySQL 8.4 | Banco de dados |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização |
| JavaScript | Interatividade |
| Tailwind CSS | Estilização da interface |
| Vite | Gerenciamento dos recursos frontend |

## ⚙️ Pré-requisitos

Antes de executar o projeto, é necessário ter instalado:

- PHP 8.3 ou compatível com o projeto.
- Composer.
- Node.js 20 ou superior.
- NPM.
- MySQL 8.4 ou compatível.
- Git.
- Navegador atualizado.

### Windows
Recomenda-se utilizar o **Laragon**, que facilita a configuração do PHP e MySQL.

### Linux
Recomenda-se utilizar uma distribuição baseada em Ubuntu ou Debian, com PHP, Composer, Node.js, NPM e MySQL instalados.

## 📥 Como baixar o projeto

### 🪟 Windows — Utilizando Laragon

1. Instale o Git e o Laragon.
2. Abra o Laragon.
3. Clique em **Start All** para iniciar os serviços.
4. Abra o terminal do Laragon.
5. Entre na pasta `www`:

```bash
cd C:\laragon\www
```

6. Clone o repositório:

```bash
git clone https://github.com/brunoaugusto6567/BarberPro.git
```

7. Entre na pasta do projeto:

```bash
cd BarberPro
```

O projeto ficará localizado em:

```text
C:\laragon\www\BarberPro
```

### 🐧 Linux — Utilizando Apache

1. Instale as ferramentas necessárias.
2. Abra o terminal.
3. Acesse a pasta `/var/www/html`:

```bash
cd /var/www/html
```

4. Clone o repositório:

```bash
sudo git clone https://github.com/brunoaugusto6567/BarberPro.git
```

5. Entre na pasta:

```bash
cd BarberPro
```

6. Ajuste a propriedade dos arquivos para seu usuário:

```bash
sudo chown -R "$USER":"$USER" BarberPro
```

O projeto ficará localizado em:

```text
/var/www/html/BarberPro
```

## 🚀 Como executar o projeto

Os próximos passos devem ser realizados dentro da pasta `BarberPro`, tanto no Windows quanto no Linux.

### 1. Instalar as dependências

Instale as dependências do PHP:

```bash
composer install
```

Instale as dependências do JavaScript:

```bash
npm install
```

### 2. Configurar o arquivo de ambiente

Crie uma cópia do arquivo `.env.example` com o nome `.env`.

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

**Linux:**

```bash
cp .env.example .env
```

### 3. Gerar a chave da aplicação

Execute:

```bash
php artisan key:generate
```

### 4. Configurar o banco de dados

Crie um banco de dados MySQL com o nome:

```text
barberpro
```

Depois, abra o arquivo `.env` e configure as informações de conexão:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=barberpro
DB_USERNAME=root
DB_PASSWORD=
```

Caso seu MySQL utilize outro usuário ou senha, altere os valores correspondentes.

### 5. Executar as migrations

Com o banco de dados criado e configurado, execute:

```bash
php artisan migrate
```

Esse comando cria as tabelas necessárias para o funcionamento do sistema.

### 6. Criar o link de armazenamento

Execute:

```bash
php artisan storage:link
```

Esse comando permite acessar os arquivos enviados para o armazenamento público da aplicação.

### 7. Iniciar o projeto

Abra dois terminais na pasta do projeto.

**Terminal 1 — Servidor Laravel:**

```bash
php artisan serve
```

**Terminal 2 — Vite:**

```bash
npm run dev
```

### 8. Acessar a aplicação

Abra o navegador e acesse:

```text
http://127.0.0.1:8000
```

Ou:

```text
http://localhost:8000
```

**Observação:** o comando `php artisan serve` inicia o servidor de desenvolvimento do Laravel na porta 8000. Portanto, não é necessário configurar um domínio local no Apache para seguir esse procedimento.

## 🎨 Identidade Visual

O BarberPro possui uma identidade visual própria, baseada em tons de azul, transmitindo profissionalismo e modernidade.

A interface conta com:

- Tema claro e escuro.
- Layout responsivo.
- Painéis específicos para clientes e barbeiros.
- Navegação organizada.
- Logo e identidade visual próprias.

## 📊 Status do Projeto

**Em desenvolvimento.**

O projeto está em constante evolução, recebendo melhorias e novas funcionalidades.

---

**BarberPro — Mais organização para barbearias, mais praticidade para clientes.**