## PHP REST API Example (Educational Project)

This project is a **minimal but structured** REST API in PHP, designed for educational purposes.  
It shows how to build an API in a way that **resembles professional practices**, while still being easy to understand and extend.

### Features

- **Hello World endpoint**
  - `GET /api/helloworld`
  - No database access – ideal to test connectivity and basic routing.

- **Product API (partial CRUD)**
  - `GET /api/product` – list all products
  - `GET /api/product/:id` – show a single product
  - `POST /api/product` – create a new product
  - **TODOs** are left in the code for:
    - `PUT /api/product/:id` – update a product
    - `DELETE /api/product/:id` – delete a product

- **Database**
  - Uses **MySQL/MariaDB** via PDO.
  - Example `products` table and seed data in `db/schema.sql`.

- **Security (Authentication hook)**
  - Very simple symmetric-token check using the `Authorization: Bearer <token>` header.
  - Secret token is configured in `config/config.php`.
  - **TODOs and hooks** are provided to:
    - Replace the trivial static token with an HMAC/JWT.
    - Extend to **asymmetric** tokens (public/private keys).

- **Validation**
  - Centralized validation for incoming `POST /api/product` requests.
  - Hooks and TODOs to add more complex validation rules.

- **API Documentation**
  - Endpoints are documented with **apidoc**-style comments.
  - To generate docs:

    ```bash
    apidoc -i public/api -o docs
    ```

### Project Structure

- **`public/`**
  - Document root for Apache.
  - Contains `.htaccess` for URL rewriting and the API endpoint scripts.
- **`public/api/helloworld.php`**
  - Simple status endpoint, good for initial tests.
- **`public/api/product.php`**
  - Entry point for all Product-related REST actions.
- **`src/`**
  - `Database.php` – PDO connection factory.
  - `Security/Auth.php` – simple token-based authorization.
  - `Repository/ProductRepository.php` – data access layer.
  - `Service/ProductService.php` – business logic & validation integration.
  - `Validation/ProductValidator.php` – request validation for products.
- **`config/config.php`**
  - Database configuration and API secret.
- **`db/schema.sql`**
  - SQL script to create the `products` table and insert 10 sample products.

### Requirements (Typical Student Setup)

- Apache HTTP Server (with PHP enabled)
- PHP 8.x (recommended)
- MySQL or MariaDB
- VS Code
- Git
- Postman (or similar HTTP client)
- `apidoc` CLI (`npm install -g apidoc` or similar)

### Installation

1. **Clone the repository**

   ```bash
   git clone <your-repo-url> api-rest-cursor
   cd api-rest-cursor
   ```

2. **Create the database and tables**

   - Create a database (e.g. `demo_api`).
   - Import the schema:

   ```bash
   mysql -u your_user -p demo_api < db/schema.sql
   ```

3. **Configure the project**

   Edit `config/config.php`:

   - Set DB host, name, user, password.
   - Set `API_SECRET` to a value of your choice (used by the simple token auth).

4. **Configure Apache**

   - Point the **DocumentRoot** of a virtual host to the `public/` folder.
   - Ensure `AllowOverride All` is enabled so `.htaccess` works.

5. **Test the API**

   - **Hello World**

     ```bash
     curl http://localhost/api/helloworld
     ```

   - **List products (with Authorization token)**

     ```bash
     curl -H "Authorization: Bearer YOUR_SECRET_TOKEN" http://localhost/api/product
     ```

### Generating API Documentation

From the project root:

```bash
apidoc -i public/api -o docs
```

Then open `docs/index.html` in your browser.

### Educational TODOs (For Students)

- **Product CRUD**
  - Implement `PUT /api/product/:id` (update) in `public/api/product.php` and `ProductService`.
  - Implement `DELETE /api/product/:id` (delete) in `public/api/product.php` and `ProductService`.

- **Validation**
  - Add more rules in `ProductValidator` (e.g. max length, forbidden words, etc.).
  - Introduce different validation profiles for create vs update.

- **Security**
  - Replace the static `API_SECRET` token check with:
    - A signed token using HMAC.
    - Or a JWT library.
  - Extend the design to support an **asymmetric** token (public/private keys).

- **Error Handling**
  - Standardize error responses in a small helper (e.g. `sendJsonError()`).
  - Add more detailed error codes/messages for validation failures.

### Suggestions to Improve the Project (Pedagogical Angle)

- **Git Exercises**
  - Ask students to create feature branches for `update-product` and `delete-product`.
  - Perform code reviews focusing on separation of concerns.

- **Postman Collections**
  - Provide a starter collection and ask students to extend it.

- **Security Extensions**
  - As an advanced exercise, introduce public/private key pairs and let students implement asymmetric token validation while reusing the `Auth` abstraction.


