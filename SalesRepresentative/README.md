# MkMage SalesRepresentative Module

## Overview
This comprehensive module enables businesses to manage sales representatives, track commissions, assign customers to sales reps, and manage commission payments. It provides a complete solution for sales team management and commission tracking within Magento.

## Use Cases

### 1. Sales Team Management
- **Scenario**: Managing a team of sales representatives
- **Use Case**: Create and manage sales representative profiles with contact information, commission rates, and status
- **Benefit**: Centralized sales team management and organization

### 2. Commission Tracking & Calculation
- **Scenario**: Tracking commissions for sales representatives
- **Use Case**: Automatically calculate commissions based on order value and commission rates
- **Benefit**: Accurate commission tracking and reduced manual calculations

### 3. Customer Assignment
- **Scenario**: Assigning customers to specific sales representatives
- **Use Case**: Link customers to sales reps for personalized service and commission tracking
- **Benefit**: Better customer relationship management and accountability

### 4. Commission Payment Management
- **Scenario**: Managing commission payments to sales representatives
- **Use Case**: Track payment status (Pending, Paid, etc.) for each commission
- **Benefit**: Streamlined commission payment process

### 5. Sales Performance Analytics
- **Scenario**: Analyzing sales representative performance
- **Use Case**: View orders, commissions, and sales data per sales representative
- **Benefit**: Data-driven performance evaluation and incentive planning

### 6. Order-Based Commission Assignment
- **Scenario**: Assigning commissions when orders are placed
- **Use Case**: Automatically assign sales rep and calculate commission on order placement
- **Benefit**: Real-time commission tracking

### 7. Admin Access Control
- **Scenario**: Restricting admin access based on sales rep assignments
- **Use Case**: Sales reps can only view their assigned customers and orders
- **Benefit**: Enhanced security and data privacy

### 8. Custom Pricing Permissions
- **Scenario**: Allowing sales reps to set custom prices
- **Use Case**: Enable sales reps to offer discounts or custom pricing to their customers
- **Benefit**: Flexible pricing strategies and better customer relationships

### 9. Email Notifications
- **Scenario**: Notifying sales reps about new orders
- **Use Case**: Send email notifications to sales reps when orders are placed for their customers
- **Benefit**: Timely communication and better customer service

### 10. Customer Group Assignment
- **Scenario**: Assigning sales reps to customer groups
- **Use Case**: Automatically assign sales reps based on customer group membership
- **Benefit**: Automated sales rep assignment and management

## Installation

1. Copy the module to `app/code/MkMage/SalesRepresentative`
2. Enable the module:
   ```bash
   php bin/magento module:enable MkMage_SalesRepresentative
   ```
3. Run setup upgrade:
   ```bash
   php bin/magento setup:upgrade
   ```
4. Compile DI:
   ```bash
   php bin/magento setup:di:compile
   ```
5. Deploy static content:
   ```bash
   php bin/magento setup:static-content:deploy
   ```
6. Flush cache:
   ```bash
   php bin/magento cache:flush
   ```

## Features

### Sales Representative Management
- Create and manage sales representative profiles
- Assign sales reps to admin users
- Set commission rates per sales rep
- Upload sales rep avatars/photos
- Track sales rep status (Active/Inactive)

### Commission Management
- Automatic commission calculation on order placement
- Commission rate configuration per sales rep
- Commission amount tracking per order
- Payment status tracking (Pending, Paid, etc.)
- Commission Manager grid for viewing all commissions

### Customer Assignment
- Assign customers to sales representatives
- Customer group-based automatic assignment
- View assigned sales rep in customer details
- Sales rep information display on frontend

### Order Integration
- Assign sales rep to orders
- Display sales rep information in order details
- Commission tracking per order
- Payment status management

### Admin Features
- Sales Representative grid management
- Commission Manager grid
- Customer assignment interface
- Order assignment interface
- Access control based on sales rep assignments

### Frontend Features
- Display sales rep information on order pages
- Sales rep contact information for customers

## Configuration

Navigate to **Stores > Configuration > MkMage > Sales Representative** to configure:

- **Enable Module**: Enable/disable the module
- **Allow Custom Price**: Allow sales reps to set custom prices
- **Allow Access to Sales**: Grant sales reps access to sales orders
- **Allow Access to Customers**: Grant sales reps access to customer data
- **Assign Sales Rep**: Configure customer group to sales rep assignments

## Database Schema

The module creates the following tables:
- `MkMage_sales_reps`: Sales representative profiles
- `MkMage_commission_manager`: Commission tracking

Adds columns to:
- `sales_order`: Sales rep ID, commission rate, commission amount, payment status
- `sales_order_grid`: Same as sales_order for grid display
- `customer_entity`: Sales representative assignment

## Admin Menu

- **Sales > Commission Manager**: Manage commissions and payments
- **Sales > Sales Representative**: Manage sales representatives
- **Customers > Sales Representative**: View sales rep assignments

## API Endpoints

The module provides REST API endpoints for:
- Sales representative management
- Commission management
- Customer assignment

## Requirements

- Magento 2.3.x or higher
- PHP 7.4 or higher

## Permissions

The module creates ACL resources for:
- Commission Manager access
- Sales Representative management
- Customer and order access control

## Technical Details

- **Observers**: 
  - Order placement after
  - Customer save after
  - Commission save after
- **Plugins**: 
  - Customer UI component
  - Order restrictions
  - User save
- **Setup Patches**: 
  - Create sales rep role
  - Add customer sales rep attribute

## Support

For issues and questions, please contact the development team.