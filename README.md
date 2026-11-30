# Portal do Aluno (https://theos.nfy.fyi)

Aplicação acadêmica em PHP e MySQL para cadastro, autenticação e gerenciamento de alunos.

## Funcionalidades
- Páginas Início, Sobre, Contato, Login e Cadastro.
- Autenticação com sessão e encerramento seguro da sessão.
- Cadastro, consulta, busca, edição e exclusão de alunos.
- Validação de formulários, proteção CSRF e consultas PDO preparadas.
- Senhas armazenadas com `password_hash()` e verificadas com `password_verify()`.

## Requisitos
- PHP 8.1 ou superior com PDO MySQL.
- MySQL 5.7+ ou MariaDB compatível.
- Servidor web com suporte a PHP.

## Instalação local
1. Clone o repositório.
2. Crie o banco `bd_alunos` no MySQL e importe `database/bd_alunos.sql`.
3. Configure `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASS` no ambiente, ou crie `config/database.local.php` a partir de `config/database.local.example.php`.
4. Abra `index.php` em um servidor PHP. Para teste local: `php -S localhost:8000`.

## Publicação no InfinityFree
1. Crie uma conta gratuita e um subdomínio no InfinityFree.
2. No painel de hospedagem, crie uma base MySQL e importe `database/bd_alunos.sql` pelo phpMyAdmin.
3. Copie `config/database.local.example.php` para `config/database.local.php` e preencha os dados exatos exibidos em MySQL Databases. O hostname não é `localhost`.
4. Envie o conteúdo do repositório para a pasta `htdocs` do site, sem enviar `.gitignore` nem arquivos locais.
5. Acesse o subdomínio HTTPS e teste cadastro, login, consulta, edição e exclusão.

O arquivo `config/database.local.php` está no `.gitignore` e não deve ser enviado ao GitHub.

## Estrutura
- `config/`: conexão com o banco.
- `includes/`: sessão, funções comuns e layout.
- `database/`: script SQL.
- `assets/`: CSS e JavaScript.
- Arquivos PHP da raiz: páginas e operações do sistema.

## Observações
O cadastro público cria contas que podem acessar a área de gerenciamento. Para uso real, deve-se implementar perfis e permissões de administrador/aluno, além de HTTPS e credenciais fortes no servidor. O formulário de contato é demonstrativo e não envia mensagens.
