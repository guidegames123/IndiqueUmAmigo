# Indique um Amigo

## Descrição
Aplicação simples de indicação de amigos, construída com **Laravel (PHP) + MySQL** no backend e um **HTML/JS simples** no front-end usando **fetch API** para enviar e listar indicações.

## Pré-requisitos

- PHP >= 8.1  
- Composer  
- MySQL  
- XAMPP, Laragon ou outro servidor local para rodar PHP e MySQL

## Instalar dependências do Laravel

```bash
composer install
```

## Configurar o ambiente

```bash
cp .env.example .env
```

Edite o `.env` para configurar o banco de dados:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=indiqueumamigo
DB_USERNAME=root
DB_PASSWORD=
```

> Certifique-se de criar o banco `indiqueumamigo` no MySQL antes de rodar as migrations.

## Gerar a chave da aplicação

```bash
php artisan key:generate
```

## Rodar as migrations

```bash
php artisan migrate
```

> Para reiniciar do zero (apaga todas as tabelas):

```bash
php artisan migrate:fresh
```

## 6️⃣ Rodar o servidor Laravel

```bash
php artisan serve
```

Servidor rodando em: `http://127.0.0.1:8000`

## 7️⃣ Front-end

1. Abra o arquivo `index.html` no navegador.  
2. Preencha o formulário e clique em **Enviar Indicação**.  
3. A lista de indicações será carregada automaticamente.

## 8️⃣ Estrutura do projeto

- **app/Models/IndicacaoModel.php** → Model do Laravel  
- **app/Http/Controllers/IndicacaoController.php** → Controller da API  
- **database/migrations/** → Migration que cria a tabela `indicacoes`  
- **index.html** → Front-end que envia e lista indicações via fetch  

## 9️⃣ Rotas da API

```php
Route::post('/indicar', [IndicacaoController::class, 'store']);
Route::get('/indicacoes', [IndicacaoController::class, 'index']);
```

## 10️⃣ Testando

- **Adicionar indicação:** POST `/api/indicar` com JSON `{ nome, email, telefone }`  
- **Listar indicações:** GET `/api/indicacoes` retorna array de indicações  

## 11️⃣ Dicas

- Se der erro de CORS ao abrir o `index.html` diretamente, rode o front-end pelo Laravel ou use uma extensão de navegador para CORS.
- Para desenvolvimento rápido, abra `index.html` e rode `php artisan serve` ao mesmo tempo.
