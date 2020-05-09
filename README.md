# leitesolforms

> Formulários de contato para a Leite Sol

# Deploy

## Backend

- Copie a pasta `backend` para o servidor;
- Altere as permissões da pasta `backend` (`sudo chown -R www-data:www-data backend`);
- Renomeie o arquivo `.env.example` para `.env`;
- Altere as configurações de banco de dados no arquivo `.env`;
- Execute o comando `composer install` para instalar as dependências da aplicação;
- Execute o comando `php artisan migrate:fresh --seed` para criar as tabelas no banco de dados;

## Frontend

- Copie o arquivo `.htaccess` para a pasta `dist`;
- Copie a pasta `dist` para o servidor;
- Altere o valor da propriedade `API_URL` no arquivo `config.js` para o endereço do backend;