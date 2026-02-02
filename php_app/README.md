# Caixa de Casal - Sistema de Controle Financeiro

## Instalação

1. **Requisitos:**
   - PHP 7.4 ou superior.
   - MySQL ou MariaDB.

2. **Banco de Dados:**
   - Crie um banco de dados chamado `caixa_casal`.
   - Importe o arquivo `database.sql` para criar as tabelas.

3. **Configuração:**
   - O arquivo `config/config.php` tenta detectar a URL automaticamente.
   - Verifique as credenciais do banco de dados no início do arquivo `config/config.php` se necessário.

## Como Rodar (Servidor Embutido do PHP)

A maneira mais fácil de testar é usando o servidor embutido do PHP.

1. Abra o terminal na pasta raiz deste projeto (`php_app/`).
2. Execute o comando:
   ```bash
   php -S localhost:8000 -t public
   ```
3. Abra o navegador em: [http://localhost:8000](http://localhost:8000)

## Como Rodar (Apache/XAMPP)

1. Mova a pasta `php_app` para dentro do seu diretório web (ex: `htdocs`).
2. Acesse `http://localhost/php_app/public`.

## Funcionalidades

- **Login/Cadastro:** Crie sua conta.
- **Vínculo:** Convide seu parceiro(a) com um código para compartilhar os lançamentos.
- **Transações:** Registre entradas e saídas.
- **Orçamentos:** Defina limites de gastos por categoria.
- **Relatórios:** Visualize gráficos de despesas e evolução do saldo.
