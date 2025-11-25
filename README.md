# Canteen-Website-
Canteen Website for online ordering food 

🍽️ Canteen Website – Project Documentation

📌 Project Objective

The objective of this project is to develop an easy-to-use online canteen ordering system that allows students to browse menu items, place orders, and view prices. The admin can manage menu items, update prices, and track total revenue.
The project aims to:
•	Digitize the traditional canteen ordering process
•	Reduce waiting time
•	Improve order management efficiency
•	Maintain a clean and structured database for orders and menu items
________________________________________

📊 Dataset Source

The data used in this project comes from the MySQL database, included in the SQL file provided in the repository:
📁 canteen_db.sql
•	Contains menu items table
•	Contains orders table
•	Includes structure + sample entries
This SQL file acts as the dataset for the project.
________________________________________

🛠️ Steps Performed

1. Frontend Development
•	Designed using HTML, CSS, and JavaScript
•	Created pages for:
o	Home Page
o	Menu Page
o	Order Page
o	Admin Login Page
o	Admin Dashboard
________________________________________
2. Backend Development
•	Implemented using PHP
•	Connected PHP pages with MySQL database
•	Handled:
o	Order insertion
o	Displaying menu items
o	Calculating total revenue
o	Admin authentication
________________________________________
3. Database Setup
•	Imported canteen_db.sql into phpMyAdmin
•	Created tables:
o	menu_items
o	orders
o	(Optional) admin
•	Ensured all fields have proper data types (INT, VARCHAR, DECIMAL)
________________________________________
4. Data Cleaning
•	Verified no missing values for price, item name, and order quantity
•	Removed duplicate menu entries
•	Ensured correct price formatting (two decimals)
________________________________________
5. Analysis (Optional for Project Report)
Using the menu + order data:
•	Identified most frequently ordered items
•	Calculated total revenue
•	Observed peak order hours
•	Created optional visualizations using Python (Matplotlib/Seaborn)
________________________________________
6. Testing
•	Tested order form submission
•	Verified admin login
•	Checked menu loading and database connectivity
•	Ensured responsive layout
________________________________________

📈 Key Results

✔ Smooth Functionality
•	Users can view menu items and place orders easily
•	Admin can manage data without backend complexity
✔ Efficient Order Processing
•	Orders stored in MySQL
•	Total revenue calculated automatically
✔ Improved User Experience
•	Clean UI
•	Simple navigation
•	Instant order confirmation
✔ Data Insights (Optional Analytics)
•	Tea and fast-food items show high demand
•	Fast-food items generate most revenue
•	Afternoon hours show highest order volume
________________________________________

