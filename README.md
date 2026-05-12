## Product Management API (Laravel)

1. Project Overview

    This project is a simple RESTful API built using Laravel that allows a vendor to manage products programmatically. It supports full CRUD operations with validation and authentication using Laravel Sanctum.

## ⚙️ Features Implemented:

2. 🟢 CRUD Operations:

    The API supports the following endpoints:

    POST /api/vendor/products → Create a new product
    GET /api/vendor/products → Retrieve all products
    GET /api/vendor/products/{id} → Retrieve a single product
    PUT /api/vendor/products/{id} → Update a product
    DELETE /api/vendor/products/{id} → Delete a product

3. 🟢 Validation Rules:

  Each product request is validated:

  name → required, string
  price → required, numeric
  stock → required, integer

4. 🟢 Authentication (Sanctum):

  Laravel Sanctum is used to protect the API routes.
  Only authenticated users (vendors) can access the product endpoints.
  Token usage:

  A token is generated using Laravel Tinker:

    $user = User::create([
        'name' => 'vendor',
        'email' => 'vendor@test.com',
        'password' => bcrypt('123456')
    ]);

  $token = $user->createToken('vendor-token')->plainTextToken;

  The token is then used in API requests:

  Authorization: Bearer YOUR_TOKEN

## 🧪 Testing Tools:

  Thunder Client Extentsion In VS Code used for testing API endpoints
  Requests tested with JSON body and Bearer token authentication
  Verified HTTP status codes:
  200 OK → Success
  201 Created → Product created
  401 Unauthorized → Missing or invalid token
  404 Not Found → Product not found

npm install
npm install @vitejs/plugin-react

npm run build
php artisan migrate:fresh --seed