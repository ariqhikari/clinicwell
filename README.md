## Dependencies

After you clone the project, you need to follow the below steps to install **backend** and **frontend** dependencies:

1. Run the following command to install **back** dependencies:

```bash
composer install
```

2. Run the following command to install **front** dependencies:

```bash
npm install
```

## Configuration

The next step is to configure the platform **environment variables**.

Before you can do this, you need to copy `.env.example` file to `.env` file, then you must configure the following elements:

|Key|Description|
|---|---|
|**APP_URL**|This is the URL that will be used to access your platform|
|**DB_HOST**|The host ip address or hostname to access your PostgreSQL database|
|**DB_PORT**|The port used to access your MySQL database|
|**DB_DATABASE**|The name of your MySQL database|
|**DB_USERNAME**|The username to authenticate to your MySQL database|
|**DB_PASSWORD**|The password to authenticate to your MySQL database|

The last step in the configuration of the platform, is the generation of the **application key**, to do this please execute the following command at the root level of the folder :

```bash
php artisan key:generate
```

## Database

The last step before being able to serve the **Helper** platform is the installation and configuration of the database.

1. Create a database on the same server that you configured in environment variables.
2. Run database migrations by executing the command

```bash
php artisan migrate
```

3. Run database seeder, to insert default **user**, **referentials** and **permissions** used by the platfom:

```bash
php artisan db:seed
```

> The credentials of the default user created by importing the SQL script in the third step are:
> 
> - **Email address**: test@example.com
> - **Password** : passw@rd

Last thing before you can server the project you need to use the following command to generate vite assets:
```bash
npm run dev
```

And voilà! You can now serve the platform as a **Laravel** application by running this command `php artisan serve` or use your favorite **WEB** server to serve it.
```bash
php artisan serve
```
