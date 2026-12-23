# Sistema de Cadastro Web (PHP POO + PDO + MySQL)

Sistema web completo de gerenciamento de **pessoas** e **usuários** desenvolvido em **PHP orientado a objetos com PDO**, **MySQL** e **Bootstrap**, incluindo área pública com galeria/lightbox e painel administrativo autenticado.

## Principais Recursos

- Área pública com listagem paginada de registros e visualização ampliada de fotos em **lightbox**
- Autenticação segura de usuários utilizando `password_hash` / `password_verify` (bcrypt) e sessões PHP
- Controle de níveis de acesso (`nivel`) e status ativo/bloqueado
- CRUD completo de pessoas e usuários com **prepared statements** (proteção contra SQL Injection)
- *Soft delete* (ativar/desativar registros) em vez de exclusão física
- Upload e redimensionamento automático de imagens (`Image.class.php`), gerando miniaturas (`img-peq/`) e versões grandes (`img-grd/`)
- Utilitário `gerar-senha.php` para geração de hashes bcrypt durante testes locais

## Tecnologias Utilizadas

- PHP 8+ (POO, PDO, Sessions, GD para imagens)
- MySQL / MariaDB
- HTML5, CSS3, Bootstrap e Font Awesome
- JavaScript

## Pré-requisitos

- PHP 8.0+ com extensões `pdo_mysql` e `gd` habilitadas
- Servidor MySQL ou MariaDB (ex.: XAMPP, WAMP, Laragon ou servidor local)

## Como Configurar o Banco de Dados e Executar

1. **Importe o banco de dados:**
   - Abra o phpMyAdmin ou terminal MySQL.
   - Importe o script [`banco/cadastro.sql`](./banco/cadastro.sql), que cria o banco `cadastro` e as tabelas `tab_pessoas` e `tab_usuarios` com dados iniciais de demonstração.

2. **Configure a conexão PDO:**
   - Copie `classes/Conexao.class.example.php` para `classes/Conexao.class.php`.
   - Informe host, nome do banco, usuário e senha do seu ambiente local.
   - *Observação:* `classes/Conexao.class.php` está no `.gitignore` para evitar o envio de credenciais ao repositório.

3. **Inicie o servidor local:**
   - Coloque a pasta no diretório do Apache (`htdocs/`) ou execute com o servidor embutido do PHP:
     ```bash
     php -S localhost:8000
     ```
   - Acesse `http://localhost:8000` (listagem pública) ou `http://localhost:8000/admin` (painel administrativo).

## Estrutura do Projeto

```text
crud-bd/
├── admin/                        # Painel administrativo protegido por sessão
│   ├── index.php                 # Login administrativo
│   ├── logado.php                # Dashboard principal
│   ├── pessoas.php               # Listagem/CRUD de pessoas
│   └── usuarios.php              # Listagem/CRUD de usuários
├── banco/
│   └── cadastro.sql              # Script de criação e carga do banco MySQL
├── classes/
│   ├── Conexao.class.example.php # Modelo PDO (copie para Conexao.class.php)
│   ├── Image.class.php           # Redimensionamento de imagens
│   ├── Pessoa.class.php          # Regras e CRUD de pessoas
│   └── Usuario.class.php         # Autenticação e CRUD de usuários
├── includes/                     # Cabeçalho e rodapé reutilizáveis
├── fotos/                        # Imagens originais enviadas
├── img-grd/                      # Imagens redimensionadas (grandes)
├── img-peq/                      # Miniaturas
├── gerar-senha.php               # Utilitário para gerar hash bcrypt
└── index.php                     # Página inicial pública
```

## Licença

Projeto desenvolvido para fins de estudo e portfólio.
