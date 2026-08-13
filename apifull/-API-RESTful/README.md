# Projeto Base Aulas de Laravel

## Dependências
- [php](https://www.php.net/downloads.php?os=windows&osvariant=windows-native&version=default)
- [composer](https://getcomposer.org/download/)
- [node](https://nodejs.org/en/download) (busque o instalador .msi)

## Como iniciar?

```sh
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```


## Organização de pasta
```sh
/app -> Coração da aplicação, onde ficar a maior parte do código e a lógica de negócios
    -> /Http/Controllers -> Arquivos de controller, mantém os métodos que são chamados nas rotas.0
    -> /Models -> pasta com os modelos ORM das entidades da apicação 
/bootstrap -> motor de inicialização do sistema
/config -> parametros de configuração da aplicação
/database -> migrations e configurações de banco de dados
/node_modules -> Dependências do node
/public -> arquivos públicos
/routes -> Rotas da aplicação
    -> /web.php -> Rotas da aplicação web, registram páginas e rotas de processamento.
/resources -> Guarda Views, arquivos de estilo em JavaScript
    -> /views/ -> pasta com as views, componentes e layouts
/vendor -> Dependências do PHP/composer

```


## API REST de Posts

A atividade implementa uma API RESTful para a entidade `Post`.

### Endpoints

| Método | Endpoint | Função |
|---|---|---|
| GET | `/api/posts` | Lista todos os posts |
| POST | `/api/posts` | Cria um post |
| GET | `/api/posts/{id}` | Exibe um post |
| PUT | `/api/posts/{id}` | Atualiza o post completo |
| PATCH | `/api/posts/{id}` | Atualiza parcialmente o post |
| DELETE | `/api/posts/{id}` | Exclui um post |

### JSON para POST

```json
{
    "titulo": "Meu primeiro post",
    "conteudo": "Conteúdo do meu primeiro post."
}
```

### JSON para PUT

```json
{
    "titulo": "Post atualizado",
    "conteudo": "Novo conteúdo do post."
}
```

### JSON para PATCH

```json
{
    "conteudo": "Somente o conteúdo foi alterado."
}
```

A API utiliza `PostApiController`, `Post`, migration `create_posts_table` e `Route::apiResource`.
