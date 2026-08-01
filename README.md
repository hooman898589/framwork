
# PHP Mini Framework

A lightweight PHP framework built from scratch with a simple architecture for creating REST APIs.

This framework provides a small MVC-like structure with:

- Custom Routing System
- FastRoute Integration
- PDO Database Connection
- Singleton Pattern
- Simple CRUD ORM
- Handler Based Controllers
- JSON API Response System


## Features

- GET, POST, PUT, DELETE routing
- FastRoute dispatcher
- Namespace support
- PDO database connection
- Singleton database manager
- Simple model system
- CRUD operations
- API response handling


# Installation

Clone the project:

```bash
git clone https://github.com/yourname/framework.git
```
Enter project directory:

```
cd framework
```

Install dependencies:

```bash
composer install
```

# Requirements

* PHP 8+
* Composer
* MySQL
* Apache / XAMPP

# Project Structure

```
framework
│
├── Conn
│   └── database.php
│
├── handler
│   └── Api
│       └── Userhandeler.php
│
├── model
│   ├── model.php
│   └── user.php
│
├── router
│   ├── api.php
│   └── base.php
│
├── vendor
│
├── composer.json
├── composer.lock
└── index.php
```

# Configuration

## Database

Database settings are located in:

```
Conn/database.php
```

Example:

```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "framework";
```

Change these values according to your database configuration.

# Database Example

Create database:

```sql
CREATE DATABASE framework;
```

Create users table:

```sql
CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100),
    lastname VARCHAR(100),
    phone VARCHAR(20)
);
```

# Routing System

Routes are defined in:

```
router/api.php
```

Example:

```php
$dispatcher->get(
    '/users',
    "handler\Api\Userhandeler@getAllUsers"
);
```

Now sending:

```
GET /users
```

will execute:

```
handler\Api\Userhandeler@getAllUsers
```

# Supported Methods

## GET

```php
$dispatcher->get('/users','Controller@index');
```

## POST

```php
$dispatcher->post('/users','Controller@store');
```

## PUT

```php
$dispatcher->put('/users/{id}','Controller@update');
```

## DELETE

```php
$dispatcher->delete('/users/{id}','Controller@delete');
```

# Creating Handler

Handlers are located in:

```
handler/Api
```

Example:

```php
namespace handler\Api;

use Model\User;

class Userhandeler
{

    public function getAllUsers()
    {
        $user = new User();

        return [
            "data"=>$user->all()
        ];
    }

}
```

The returned array will automatically be converted to JSON.

# Model System

Models are located in:

```
model
```

Example:

```php
namespace Model;

class User
{
    use crud;

    public function __construct()
    {
        $this->set_setting(
            'users',
            [
                'firstname',
                'lastname',
                'phone'
            ]
        );
    }
}
```

Each model uses the CRUD trait.

# CRUD Operations

The CRUD system is implemented in:

```
model/model.php
```

## Get All Data

```php
$user->all();
```

## Insert Data

```php
$user->create([
    "firstname"=>"Ali",
    "lastname"=>"Ahmadi",
    "phone"=>"09120000000"
]);
```

## Update Data

```php
$user->update(
    1,
    [
        "firstname"=>"Reza"
    ]
);
```

## Delete Data

```php
$user->destroy(1);
```

## Update By Slug

```php
$user->updateByslug(
    "user-slug",
    [
        "firstname"=>"Ali"
    ]
);
```

## Delete By Slug

```php
$user->destroyByslug("user-slug");
```

## Where Query

```php
$user
->where(
    "phone",
    "=",
    "09120000000"
)
->select();
```

## Limit Query

```php
$user
->limit(10,0)
->select();
```

## Join Query

```php
$user
->join(
    "orders",
    "users.id",
    "=",
    "orders.user_id"
)
->select();
```

# Database Connection

Database connection uses Singleton Pattern.

Example:

```php
$db = database::getInstance();

$conn = $db->getConnection();
```

Only one database connection instance is created.

# Request Flow

```
Client Request

      |
      v

index.php

      |
      v

Router

      |
      v

FastRoute Dispatcher

      |
      v

Handler

      |
      v

Model

      |
      v

Database

      |
      v

JSON Response
```

# API Response Example

Request:

```
GET /users
```

Response:

```json
{
    "data":[
        {
            "firstname":"Ali",
            "lastname":"Ahmadi",
            "phone":"09120000000"
        }
    ]
}
```

# Error Handling

## Not Found

Response:

```json
{
    "error":"404 Not Found"
}
```

## Method Not Allowed

Response:

```json
{
    "error":"405 Method Not Allowed"
}
```

# Composer Autoload

Make sure namespaces are configured in:

```
composer.json
```

Example:

```json
{
    "autoload":{
        "psr-4":{
            "Model\\":"model/",
            "handler\\":"handler/",
            "Conn\\":"Conn/"
        }
    }
}
```

After changing:

```bash
composer dump-autoload
```

# Future Improvements

Possible future features:

* Middleware system
* Authentication
* Request and Response classes
* Validation system
* Migration system
* Better ORM
* Dependency Injection

# License

Open source project for learning and building small PHP APIs.

# Author

Built with PHP ❤️

```
hooman
```

