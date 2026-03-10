# MkMage MergeGuestOrders Module

## Overview
This module automatically merges guest checkout orders with existing customer accounts when the email addresses match. It ensures that all orders placed by a customer (both as guest and registered) are associated with their customer account, providing a complete order history.

## Use Cases

### 1. Complete Order History
- **Scenario**: Customers who place orders as guests and later create accounts
- **Use Case**: Automatically link guest orders to customer accounts when email matches
- **Benefit**: Customers see their complete order history in one place

### 2. Customer Retention
- **Scenario**: Converting guest customers to registered customers
- **Use Case**: When a guest creates an account, their previous orders are automatically linked
- **Benefit**: Improved customer experience and increased loyalty

### 3. Order Management
- **Scenario**: Admin needs to view all orders for a customer
- **Use Case**: All orders (guest and registered) appear in customer's order history
- **Benefit**: Easier order management and customer support

### 4. Analytics & Reporting
- **Scenario**: Analyzing customer lifetime value
- **Use Case**: Accurate customer order history including guest orders
- **Benefit**: Better business intelligence and customer insights

### 5. Return & Refund Processing
- **Scenario**: Processing returns for orders placed as guest
- **Use Case**: Guest orders linked to customer account for easier return processing
- **Benefit**: Streamlined return management

## Installation

1. Copy the module to `app/code/MkMage/MergeGuestOrders`
2. Enable the module:
   ```bash
   php bin/magento module:enable MkMage_MergeGuestOrders
   ```
3. Run setup upgrade:
   ```bash
   php bin/magento setup:upgrade
   ```
4. Compile DI:
   ```bash
   php bin/magento setup:di:compile
   ```

## How It Works

The module uses two mechanisms to merge guest orders:

### 1. Order Placement Observer
- **Event**: `sales_order_place_after`
- **Action**: When a guest order is placed, checks if a customer account exists with the same email
- **Result**: If found, automatically assigns the order to that customer account

### 2. Account Creation Plugin
- **Plugin**: `afterCreateAccount` on `Magento\Customer\Model\AccountManagement`
- **Action**: When a new customer account is created, finds all guest orders with matching email
- **Result**: Links all matching guest orders to the newly created account

## Features

- **Automatic Order Merging**: No manual intervention required
- **Email-Based Matching**: Uses email address to match orders
- **Real-Time Processing**: Orders are linked immediately
- **Backward Compatible**: Works with existing orders

## Technical Details

- **Observer**: `MkMage\MergeGuestOrders\Observer\Backend\Sales\OrderPlaceAfter`
- **Plugin**: `MkMage\MergeGuestOrders\Plugin\AssignOrdersToCustomer`
- **Events**: 
  - `sales_order_place_after`
  - `customer_account_created` (via plugin)

## Requirements

- Magento 2.3.x or higher

## Notes

- Orders are matched based on email address only
- The module only processes orders where `customer_is_guest = 1`
- Order assignment happens automatically without user notification

## Support

For issues and questions, please contact the development team.
