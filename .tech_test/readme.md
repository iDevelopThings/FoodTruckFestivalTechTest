# **🌮 Food Truck Festival API Challenge**

## **Background Story**

The annual "Flavours on Wheels” food truck festival is coming to town\! The organizers need a system to manage food trucks, their menus, and track customer ratings. They've provided you with data exports from their old spreadsheet system and require you to build a proper API to power their new mobile app.

## **Your Mission**

Build a Laravel API that ingests food truck data and provides endpoints for the festival app. Remember: we care about **how** you structure your data and handle the business logic \- your use of design patterns, abstraction strategies, and architectural decisions matter more than just making it work. Show us clean separation of concerns, thoughtful data modelling, and smart use of Laravel's features.

## **Data Ingestion Requirements**

You'll receive two CSV files (create sample data yourself):

1. **trucks.csv** containing:  
   * Truck name  
   * Owner name  
   * Food type (e.g., Mexican, Thai, BBQ)  
   * Description  
   * Contact email  
   * Average preparation time (in minutes)

2. **menu\_items.csv** containing:  
   * Truck name (to match with trucks)  
   * Item name  
   * Price  
   * Category (appetizer, main, dessert, beverage)  
   * Is vegetarian (yes/no)  
   * Is available (yes/no)

## **Core Features to Implement**

### **1\. Data Ingestion**

The system needs to process the provided CSV files and populate your database. Consider:

* Data validation (emails, prices, etc.)  
* Handling duplicate entries  
* Error handling and reporting  
* Making the process repeatable/idempotent

### **2\. API Endpoints**

Build RESTful endpoints for:

* **GET /api/trucks** \- List all trucks with optional filters (food type, has vegetarian options)  
* **GET /api/trucks/{id}/menu** \- Single truck with full menu  
* **POST /api/trucks/{id}/rate** \- Submit a rating (1-5 stars) with optional comment  
* **GET /api/trucks/popular** \- Top 3 rated trucks

### **3\. Business Logic**

* Automatically calculate and cache each truck's average rating  
* Generate a "dietary\_friendly\_score" for each truck based on the percentage of vegetarian options and price accessibility (lower average price \= more accessible)  
* Add a simple search endpoint that searches across truck names and menu items

## **Bonus Points (if time permits)**

* Add a "daily special" feature where one random item per truck is discounted  
* Implement a simple recommendation system: given a menu item ID, suggest 2 other items from different trucks in the same category  
* Fun stats like average price across festival, most expensive truck, percentage of vegetarian options

## **Deliverables**

1. A GitHub repository with your Laravel application  
2. A README with:  
   * Setup instructions  
   * How to ingest the CSV data  
   * API documentation (endpoints, request/response examples)  
   * Any assumptions you made or clarifying points  
   * What you would improve given more time

## **Evaluation Criteria**

We'll be looking at:

* **Database design** \- How you structure models and relationships  
* **Code organization** \- Clean, maintainable Laravel code  
* **Data handling** \- How you process and validate the imported data  
* **API design** \- RESTful principles and consistent responses  
* **Problem-solving** \- How you handle edge cases and requirements

## **Time Expectation**

This challenge should take 4-8 hours for a mid-level Laravel developer. Don't overthink it \- we prefer clean, working code over complex over-engineered solutions\!

---

*Good luck, and may the best food truck win\! 🚚💨*

