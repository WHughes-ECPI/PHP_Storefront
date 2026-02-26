# Project Name: PHP StoreFront

## Project Description
PHP_Store_Project is a dynamic, database-driven web application developed using the MVC architecture. The purpose of this project was to design and implement a functional
e-commerce storefront that allows users to browse a product catalog, add items to a shopping cart, update quantities, clear the cart, and proceed through a checkout window. 

## Project Tasks
- **Task 1: Project Setup

- **Task 2: Define Catalog and Cart data model
  - Define data fields for products database (product_id, name, description, price)
  - Define cart storage approach (session-based cart with product_id and quantity)
- **Task 3: Create database schema
  - Create database and tables
  - Seed products table with 5+ records
- **Task 4: Build application skeleton and navigation
  - Create folder structure, shared header/footer, config, and navigation links to Catalog and Cart pages
  - Create placeholder pages: catalog.php, cart.php, checkout.php
- **Task 5: Implement database connection layer
  - Create reusable database connection(PDO)
  - Implement error handling
  - Add config for host, db, user, and password
- **Task 6: Read products from database
  - Query products tables
  - Render textual catalog showing Product_ID, Name, Description, Price, and Quantity In Cart
- **Task 7: Integrate Cart actions (CRUD)
  - Implement add/remove/update quantity actions (POST)
  - Enforce quantity >= 0 limitation
  - Update session cart and reflect totals on cart page
- **Task 8: Plan MVC refactor and folders
  - Layout MVC structure (controllers, views, models)
  - Define routes/pages and shared layout templates
- **Task 9: Create models and controllers
  - Create ProductModel(getAll, getById)
  - Create CartModel(getCart, add, remove, updateQuantity)
  - Create controllers to handle catalog/cart/checkout requests/logic and POST actions
- **Task 10: Update views and validate behaviors
  - Move HTML rendering into views
  - Verify catalog and cart navigation works
  - Verfiy cart quantities update correctly under MVC
- **Task 11: Checkout workflow and validation
  - Implement checkout page that summarizes cart items, subtotal/tax, and grand total
  - Validate cart not empty
- **Task 12: Polish UI and testing
  - Add basic store styling(CSS)
  - Add input validation messages
  - Test add/remove/update edge cases  
- **Task 13: GitHub submission packaging
  - Clean repo
  - Final README additions
  - Verify application works from fresh clone

## Project Skills Learned
- PHP server-side programming
- Model-View-Controller(MVC) architecture
- Database integration using PDO
- Session management for stateful applications
- Routing and controller logic
- CRUD operations
- Debugging and error handling
- Web application structure and organization
- GitHub version control and table management

## Language Used
- PHP - Backend logic and MVC implementation
- HTML - Frontend structure of views
- CSS - Styling and layout
- MySQL - Database storage
- SQL - Data queries and table management

## Development Process Used
- Iterative Development Process
    - Features were developed incrementally and tested individually
    - Refactoring was performed to improve structure and maintainability
    - Continuous testing and debugging ensured functional correctness

## Notes
- Apache and MySQL must be running before launching the application
- Database credentials are configured in teh config.php file
- Product fata is loaded from the MySQL database
- Cart data is stored using PHP sessions
- Entry point for the application is Public/index.php
- Application routes are managed centrally through the front controller

## Link to Project
[PHP_Store_Project] https://github.com/WHughes-ECPI/PHP_Store_Project.git

## License
This project is licensed under the GNU License
