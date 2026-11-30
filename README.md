# Portal do Aluno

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
2. Importe `database/bd_alunos.sql` no MySQL.
3. Configure as variáveis de ambiente `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASS`. Padrões: `127.0.0.1`, `bd_alunos`, `root` e senha vazia.
4. Configure o document root para a pasta do projeto.
5. Acesse `index.php` e crie uma conta na página Cadastro.

Para testar localmente, com PHP instalado, execute na raiz: `php -S localhost:8000`.

## Estrutura
- `config/`: conexão com o banco.
- `includes/`: sessão, funções comuns e layout.
- `database/`: script SQL.
- `assets/`: CSS e JavaScript.
- Arquivos PHP da raiz: páginas e operações do sistema.

## Observações
O cadastro público cria contas que podem acessar a área de gerenciamento. Para uso real, deve-se implementar perfis e permissões de administrador/aluno, além de HTTPS e credenciais fortes no servidor. O formulário de contato é apenas demonstrativo e não envia mensagens.
