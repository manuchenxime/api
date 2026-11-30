# API de Doadores — PHP + Haki + PDO + MySQL

API REST para cadastrar, consultar, atualizar e excluir doadores de sangue. O backend usa Haki para rotas, validação, respostas HTTP e injeção de dependências; PDO fica concentrado no Repository. O Model é um objeto de dados simples e **não usa Elo ORM**, evitando misturar duas estratégias de persistência.

## Requisitos

- PHP 8.2 ou superior
- Composer
- MySQL 8 ou compatível
- Extensão `pdo_mysql` habilitada no PHP

## Instalação

1. Copie os arquivos deste pacote para a pasta raiz do projeto. Faça backup dos arquivos antigos antes de substituir.
2. No terminal, na raiz do projeto, instale as dependências:

   ```powershell
   composer install
   ```

   Se ainda não existir `composer.lock`, rode `composer update` uma vez e depois use `composer install` nas próximas instalações.

3. Crie o arquivo `.env` a partir do exemplo:

   ```powershell
   Copy-Item .env.example .env
   ```

4. Edite `.env` com o usuário e a senha do seu MySQL.
5. Crie o banco e a tabela executando `database/schema.sql` no MySQL Workbench ou no terminal:

   ```powershell
   mysql -u root -p < database/schema.sql
   ```

   Se você já tinha uma tabela `doadores` criada pela versão antiga do projeto (com `criado_em`, mas sem `cep` e `atualizado_em`), faça backup e execute `database/upgrade_existing.sql` uma única vez. Não execute esse arquivo se as duas colunas já existirem.

6. Atualize o autoload e confira a configuração:

   ```powershell
   composer dump-autoload
   php vendor/bin/haki check
   php vendor/bin/haki db
   ```

7. Inicie o servidor:

   ```powershell
   php -S localhost:8000 -t public
   ```

8. Abra `http://localhost:8000/`. A resposta deverá mostrar o estado online da API.

## Endpoints

| Método | Rota | Descrição |
|---|---|---|
| GET | `/health` | Verifica se a API está no ar |
| GET | `/doadores` | Lista doadores com paginação |
| GET | `/doadores/{id}` | Busca um doador |
| POST | `/doadores` | Cadastra um doador |
| PUT | `/doadores/{id}` | Substitui os dados editáveis do doador |
| PATCH | `/doadores/{id}` | Atualiza apenas os campos enviados |
| DELETE | `/doadores/{id}` | Exclui o registro |

### Filtros da listagem

`GET /doadores?pagina=1&por_pagina=20&busca=ana&cidade=Rio%20Branco&tipo_sanguineo=O-&status=ATIVO`

Os filtros são opcionais. `por_pagina` é limitado a 100.

### Exemplo de cadastro (JSON)

```json
{
  "nome": "Ana Silva",
  "data_nascimento": "2000-05-20",
  "tipo_sanguineo": "O-",
  "telefone": "68999998888",
  "email": "ana@example.com",
  "cidade": "Rio Branco",
  "cep": "69900000"
}
```

`email` e `cep` são opcionais e podem ser enviados como `null` ou omitidos. `status` começa como `ATIVO`; no `PUT`, se omitido, volta para `ATIVO`; no `PATCH`, só muda quando enviado (`ATIVO` ou `INATIVO`).

## CORS

O `.env.example` libera por padrão `http://localhost:5173`, origem comum do Vite. Altere `CORS_ORIGIN` para a origem real do frontend. Em produção, não use `*`; libere apenas os domínios autorizados.

## Notas importantes

- Esta é uma base funcional de desenvolvimento, não uma implantação pronta para produção.
- Dados de doadores são dados pessoais. Antes de disponibilizar a API publicamente, implemente autenticação, autorização por perfil, controle de acesso, logs adequados, HTTPS, backups e políticas de retenção conforme a LGPD.
- A API não substitui a triagem clínica do hemocentro. O cadastro não significa que a pessoa esteja apta a doar.
- O `DELETE` remove o registro fisicamente. Para um sistema real, avalie exclusão lógica e retenção de histórico.
