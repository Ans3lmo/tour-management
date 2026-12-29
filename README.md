
# Tour Management

Sistema web administrativo para gerenciamento de viagens
turísticas, desenvolvido como parte do teste prático de
desenvolvimento de software da COINPEL.

## Sobre o projeto

O Tour Management tem como objetivo centralizar o gerenciamento
de viagens, veículos, motoristas e usuários administradores,
facilitando a organização das operações de uma empresa de turismo.

O sistema foi desenvolvido utilizando a arquitetura monolítica
do Laravel, seguindo o padrão MVC (Model-View-Controller),
com foco na organização, segurança, responsividade e
reutilização de código.

## Tecnologias utilizadas

- PHP
- Laravel 12
- PostgreSQL
- Blade
- Tailwind CSS 4
- JavaScript
- Vite
- Lucide Icons
- PHPUnit
- Laravel Pint
- Git e GitHub

## Funcionalidades

### Autenticação e segurança

- Autenticação de usuários administradores.
- Redefinição obrigatória de senha no primeiro acesso.
- Armazenamento seguro de senhas utilizando hash bcrypt.
- Proteção de rotas através de middlewares.
- Proteção CSRF nos formulários.
- Limitação de tentativas de login.
- Encerramento seguro da sessão.

### Gerenciamento de viagens

- Cadastro, listagem, edição e exclusão de viagens.
- Definição de origem, destino, partida e chegada.
- Vinculação de veículos e motoristas.
- Validação da ordem cronológica dos horários.
- Validação de origem e destino distintos.

### Gerenciamento de veículos

- Cadastro, listagem, edição e exclusão de veículos.
- Registro de placa, marca, modelo e capacidade.
- Validação de formato e unicidade da placa.
- Bloqueio da exclusão de veículos vinculados a viagens.

### Gerenciamento de motoristas

- Cadastro, listagem, edição e exclusão de motoristas.
- Registro de nome, CPF, CNH e telefone.
- Validação de formato e unicidade dos documentos.
- Bloqueio da exclusão de motoristas vinculados a viagens.

### Gerenciamento de administradores

- Cadastro, listagem, edição e exclusão de usuários.
- Definição de senha provisória.
- Visualização do status de redefinição da senha.
- Proteção contra exclusão da própria conta.

### Funcionalidade adicional

O sistema verifica a disponibilidade de veículos e motoristas
durante o cadastro e a edição de viagens, impedindo que sejam
vinculados a viagens com horários sobrepostos.

## Arquitetura do projeto

O projeto utiliza o padrão MVC do Laravel:

- **Models:** representação das entidades e seus relacionamentos.
- **Views:** interfaces desenvolvidas com Blade e Tailwind CSS.
- **Controllers:** processamento das requisições e regras de negócio.
- **Middlewares:** controle de acesso às rotas protegidas.
- **Migrations:** definição da estrutura do banco de dados.
- **Seeders:** criação do administrador inicial.
- **Routes:** definição das rotas web e da API REST.

### Estrutura de diretórios

    app/
    ├── Http/
    │   ├── Controllers/
    │   └── Middleware/
    └── Models/

    config/
    └── admin.php

    database/
    ├── factories/
    ├── migrations/
    └── seeders/

    public/
    └── images/

    resources/
    ├── css/
    ├── js/
    └── views/
        ├── auth/
        ├── drivers/
        ├── layouts/
        ├── trips/
        ├── users/
        └── vehicles/

    routes/
    ├── api.php
    └── web.php

    tests/
    └── Feature/

## Instalação e execução

### Pré-requisitos

- PHP 8.3 ou superior
- Composer
- Node.js 22.12 ou superior e npm
- PostgreSQL
- Git
- Extensões PHP necessárias ao Laravel, incluindo PDO PostgreSQL
- PDO SQLite para execução dos testes automatizados

Ambiente utilizado durante o desenvolvimento:

- PHP 8.5
- Laravel 12
- PostgreSQL 17

### 1. Clonar o repositório

    git clone https://github.com/Ans3lmo/tour-management.git
    cd tour-management

### 2. Instalar as dependências

    composer install
    npm ci

### 3. Configurar as variáveis de ambiente

No Windows (PowerShell):

    Copy-Item .env.example .env

No Linux ou macOS:

    cp .env.example .env

Gerar a chave da aplicação:

    php artisan key:generate

### 4. Configurar o banco de dados

Criar um banco de dados no PostgreSQL chamado:

    tour_management

Configurar as seguintes variáveis no arquivo .env:

    DB_CONNECTION=pgsql
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_DATABASE=tour_management
    DB_USERNAME=postgres
    DB_PASSWORD=

Preencher DB_PASSWORD com a senha do PostgreSQL local.

### 5. Configurar o administrador inicial

No arquivo .env, configurar:

    ADMIN_NAME="Administrador"
    ADMIN_EMAIL=admin@tour.test
    ADMIN_PASSWORD=

Preencher ADMIN_PASSWORD com uma senha provisória de, no mínimo,
oito caracteres e, no máximo, 72 bytes.

A senha deverá ser redefinida obrigatoriamente no primeiro acesso.

### 6. Executar as migrations e o seeder

    php artisan config:clear
    php artisan migrate --seed

Esse comando cria as tabelas necessárias e cadastra o
administrador inicial.

### 7. Compilar os arquivos do front-end

    npm run build

### 8. Iniciar o servidor

    php artisan serve

Acessar a aplicação em:

    http://127.0.0.1:8000

Alternativamente, para execução local:

    php -S 127.0.0.1:8000 -t public

Utilizar as credenciais configuradas nas variáveis ADMIN_EMAIL
e ADMIN_PASSWORD para realizar o primeiro acesso.

Durante o desenvolvimento, é possível utilizar o Vite em
um terminal separado:

    npm run dev

## API REST

O projeto disponibiliza um endpoint para consulta das viagens
cadastradas no sistema.

| Método | Endpoint | Descrição |
| ------ | -------- | --------- |
| GET | /api/trips | Lista todas as viagens cadastradas |

URL para consulta local:

    http://127.0.0.1:8000/api/trips

### Exemplo de resposta

Status HTTP: 200 OK

    [
        {
            "id": 1,
            "origin": "Pelotas",
            "destination": "Porto Alegre",
            "departure_at": "2027-01-10T08:00:00.000000Z",
            "arrival_at": "2027-01-10T12:00:00.000000Z",
            "vehicle_id": 1,
            "driver_id": 1
        }
    ]

O endpoint é público, somente para leitura, e retorna as
viagens ordenadas pelo horário de partida.

## Testes automatizados

Os testes foram desenvolvidos utilizando PHPUnit, com um banco
SQLite em memória, isolado do PostgreSQL da aplicação.

Para executar os testes, após instalar as dependências e
compilar os arquivos do front-end:

    php artisan test

Foram implementados 12 testes automatizados, distribuídos
entre três classes:

### AuthenticationTest

- Redirecionamento da página inicial.
- Acesso à página de login.
- Proteção dos módulos administrativos.
- Isolamento do banco de dados de testes.

### AdminAccessTest

- Autenticação de administradores.
- Redefinição obrigatória de senha.
- Alteração e armazenamento seguro da senha.
- Proteção contra exclusão da própria conta.

### TripTest

- Cadastro de viagens.
- Bloqueio de conflitos de horários.
- Validação cronológica de partida e chegada.
- Retorno JSON da API REST.

Também foram realizados testes manuais utilizando PostgreSQL,
incluindo operações de CRUD, validações, autenticação,
responsividade e regras de negócio.

### Padronização do código

O Laravel Pint foi utilizado para padronizar a formatação
dos arquivos PHP.

Verificar a formatação:

    ./vendor/bin/pint --test

No Windows:

    .\vendor\bin\pint.bat --test

## Decisões técnicas e limitações

- Utilização do Eloquent ORM para manipulação dos registros
  e relacionamentos entre as entidades.
- Reutilização de formulários e layouts através do Blade.
- Utilização de migrations para versionamento da estrutura
  do banco de dados.
- Proteção das credenciais através de variáveis de ambiente.
- Validação de CPF e CNH por quantidade de dígitos e unicidade,
  sem verificação de autenticidade dos documentos.
- A validação de disponibilidade não possui um mecanismo
  específico para impedir conflitos em requisições simultâneas.
- A API é pública e somente para leitura. Em um ambiente de
  produção, sua política de acesso deverá ser avaliada.
- Os horários não possuem gerenciamento específico de fusos
  horários.
- Os testes automatizados cobrem regras essenciais, mas não
  representam cobertura integral da aplicação.

## Experiência de desenvolvimento

Este projeto representou meu primeiro contato prático com
PHP, Laravel e PostgreSQL, permitindo ampliar os conhecimentos
adquiridos durante o curso de Análise e Desenvolvimento
de Sistemas.

Durante o desenvolvimento, foram utilizados recursos de
documentação e inteligência artificial como apoio ao aprendizado,
à implementação, à resolução de erros e à revisão do código.

O processo envolveu implementação gradual, execução de testes,
análise de erros e estudo dos conceitos utilizados na aplicação.

## Autor

**Guilherme dos Santos Anselmo**

Estudante de Análise e Desenvolvimento de Sistemas
- UniSenac Pelotas

GitHub: https://github.com/Ans3lmo
