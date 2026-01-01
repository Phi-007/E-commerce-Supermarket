# 🛒 Supermarket Texas - E-Commerce Website

Welcome to **Supermarket Texas**, a vibrant and dynamic e-commerce platform designed to bring the essence of Texas shopping right to your fingertips! 🌟 Whether you're a proud Texan or just visiting, this website is your gateway to a world of products, from fresh groceries to the latest gadgets. Built with passion and a focus on user experience, it's crafted to make online shopping as fun and easy as a stroll through a bustling Texas market.

## 📖 About the Project

Imagine a supermarket that's always open, with shelves stocked full of everything you need. **Supermarket Texas** is an ongoing project that showcases the power of dynamic web development. While it's not fully complete yet, it already demonstrates robust features like real-time product fetching, category-based browsing, and an intuitive admin panel. This isn't just a static site—it's a living example of how databases and server-side scripting can create interactive, responsive experiences.

**Note:** This project is **incomplete** and serves as a demonstration of core e-commerce functionalities. Features like user authentication, shopping cart, payment processing, and order management are still under development. Think of it as a sneak peek into the future of online shopping in Texas! 🚀

## ✨ Features

Here's what makes **Supermarket Texas** shine so far:

- **🏠 Home Page**: A welcoming landing page with featured products, categories, and brands. Random products are displayed to keep things fresh!
- **📦 Product Display**: Browse products dynamically fetched from the database. View details, images, and descriptions for each item.
- **🔍 Search Functionality**: Find products quickly with keyword-based search. No more endless scrolling!
- **📂 Categories & Brands**: Filter products by categories (e.g., electronics, groceries) or brands (e.g., Asus, Lenovo). Side navigation makes it effortless.
- **👨‍💼 Admin Panel**: A dedicated section for administrators to insert new products, categories, and brands. Manage your inventory like a pro!
- **📱 Responsive Design**: Built with Bootstrap for a seamless experience on desktops, tablets, and mobiles.
- **🎨 Attractive UI**: Eye-catching design with a Texas-inspired color scheme (greens and blues) and Font Awesome icons for that extra flair.

## 🛠️ Tech Stack

This project is powered by a modern, reliable tech stack:

- **Backend**: PHP (for server-side logic and database interactions)
- **Database**: MySQL (storing products, categories, brands, and more)
- **Frontend**: HTML5, CSS3, Bootstrap 5 (for responsive, beautiful layouts)
- **Icons**: Font Awesome (adding that extra visual punch)
- **Server**: XAMPP (for local development and testing)

## 🚀 Setup Instructions

Ready to dive into the world of **Supermarket Texas**? Follow these steps to get it running on your local machine. It's straightforward, but make sure you have XAMPP installed for the PHP and MySQL environment.

### Prerequisites
- **XAMPP**: Download and install from [apachefriends.org](https://www.apachefriends.org/). Start Apache and MySQL modules.
- **Web Browser**: Any modern browser like Chrome or Firefox.
- **Code Editor**: VS Code or your favorite editor for exploring the code.

### Step-by-Step Setup

1. **Clone or Download the Project**:
   - Place the project folder (`ecommerce2`) inside your XAMPP's `htdocs` directory (e.g., `C:\xampp\htdocs\ecommerce2`).

2. **Set Up the MySQL Database**:
   - Open your browser and go to `http://localhost/phpmyadmin`.
   - Create a new database named **`supermarket texas`** (yes, with the space—keep it exact!).
   - Import the database schema. (Note: Since the project is incomplete, you might need to manually create tables based on the code. Here's a quick guide:)

     **Create Tables Manually** (if no SQL dump is provided):
     - **Products Table**:
       ```sql
       CREATE TABLE products (
           product_id INT AUTO_INCREMENT PRIMARY KEY,
           product_name VARCHAR(255) NOT NULL,
           product_description TEXT,
           product_price DECIMAL(10,2),
           category_id INT,
           brand_id INT,
           product_image1 VARCHAR(255),
           product_keywords VARCHAR(255)
       );
       ```
     - **Categories Table**:
       ```sql
       CREATE TABLE categories (
           category_id INT AUTO_INCREMENT PRIMARY KEY,
           category_title VARCHAR(255) NOT NULL
       );
       ```
     - **Brands Table**:
       ```sql
       CREATE TABLE brands (
           brand_id INT AUTO_INCREMENT PRIMARY KEY,
           brand_title VARCHAR(255) NOT NULL
       );
       ```
     - Insert some sample data to see the magic:
       ```sql
       INSERT INTO categories (category_title) VALUES ('Electronics'), ('Groceries');
       INSERT INTO brands (brand_title) VALUES ('Asus'), ('Lenovo');
       INSERT INTO products (product_name, product_description, product_price, category_id, brand_id, product_image1, product_keywords)
       VALUES ('Asus Laptop', 'Powerful laptop for work and play', 999.99, 1, 1, 'asus.jpg', 'laptop electronics asus');
       ```

3. **Configure Database Connection**:
   - The connection is already set in `includes/connect.php`. It uses:
     - Host: `localhost`
     - Username: `root`
     - Password: (empty)
     - Database: `supermarket texas`
   - If your MySQL credentials differ, update this file accordingly.

4. **Run the Application**:
   - Open your browser and navigate to `http://localhost/ecommerce2/index.php`.
   - Explore the home page, click on products, try the search, and check out the admin panel at `http://localhost/ecommerce2/admin_section/index.php`.

5. **Test the Features**:
   - Add products via the admin panel.
   - Search for items using the search bar.
   - Filter by categories or brands from the sidebar.

## 📋 Usage

- **For Customers**: Browse products, search, and view details. (Cart and checkout coming soon!)
- **For Admins**: Log in to the admin panel (currently placeholder) to add new items.
- **Development**: Tweak the PHP files in `functions/` for custom logic, or update styles in `style.css`.

## 🤝 Contributing

This project is a work in progress, and contributions are welcome! If you're a developer with ideas for completing features like user login, cart functionality, or payment integration, feel free to fork and submit a pull request. Let's build the ultimate Texas supermarket together! 🇺🇸

## 📝 License

This project is created by Laozan Essmael and is for educational and demonstration purposes. All rights reserved. Feel free to use it as inspiration for your own projects!

## 🙋‍♂️ Author

**Laozan Essmael** - Passionate developer bringing Texas vibes to the web. Connect with me for more exciting projects!

---

*Remember, this is just the beginning. Stay tuned for updates as we turn **Supermarket Texas** into a fully functional e-commerce powerhouse! If you have feedback or suggestions, drop a comment. Happy shopping! 🛍️*
