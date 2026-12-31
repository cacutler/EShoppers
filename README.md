# EShoppers

An e-commerce site built with Laravel and React.

## Features

- Allow sellers to list, add, and edit their products on the website
- Allow users to buy products from sellers
- Allow users to add reviews to products

## Database Schema

**Users:**

- ID
- First Name
- Last Name
- Email
- Username
- Password
- Phone Number
- Addresses (for deliveries)
- Cart ID
- Role (Buyer, Seller, and Admin)

**Addresses:**

- ID
- User ID
- Street Address
- Street Address 2
- City
- State
- Postal Code
- Country Code
- Is Default

**Products:**
- ID
- Seller ID
- Name
- Price
- Stock Quantity
- Description

**Reviews:**
- ID
- Buyer ID
- Product ID
- Rating
- Review

**Cart:**

- ID
- User ID
- Guest Token

**Cart Items:**

- ID
- Cart ID
- Product ID
- Quantity
