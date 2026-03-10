# MkMage OrderNotes Module

## Overview
This module adds order notes functionality to Magento, allowing customers to add special instructions or notes during checkout. These notes are saved with the order and can be viewed by administrators and included in order emails.

## Use Cases

### 1. Special Delivery Instructions
- **Scenario**: Customers need to provide delivery instructions
- **Use Case**: Add notes like "Leave at front door" or "Call before delivery"
- **Benefit**: Better customer service and delivery success rates

### 2. Gift Messages
- **Scenario**: Customers purchasing gifts
- **Use Case**: Add gift messages or special instructions for gift orders
- **Benefit**: Enhanced gift shopping experience

### 3. Order Customization Requests
- **Scenario**: Customers requesting product customization
- **Use Case**: Add notes about specific product requirements or preferences
- **Benefit**: Better order fulfillment accuracy

### 4. Customer Communication
- **Scenario**: Customers need to communicate special requirements
- **Use Case**: Add notes about allergies, dietary restrictions, or preferences
- **Benefit**: Improved customer satisfaction

### 5. Order Processing Notes
- **Scenario**: Warehouse staff need customer instructions
- **Use Case**: View order notes in admin panel and order emails
- **Benefit**: Accurate order fulfillment

## Installation

1. Copy the module to `app/code/MkMage/OrderNotes`
2. Enable the module:
   ```bash
   php bin/magento module:enable MkMage_OrderNotes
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

## Features

- **GraphQL API**: Add order notes via GraphQL mutation
- **Admin Panel Display**: View order notes in order details
- **Email Integration**: Order notes included in order confirmation emails
- **Quote Integration**: Notes saved at quote level and transferred to order

## GraphQL Usage

### Mutation: setOrderNotes

```graphql
mutation {
  setOrderNotes(
    input: {
      cart_id: "your_cart_id"
      order_notes: "Please leave the package at the front door"
    }
  ) {
    success_message
  }
}
```

## Admin Features

Order notes are displayed in:
- **Sales > Orders > View Order**: Order notes section
- **Order Emails**: Included in order confirmation emails

## Database Schema

The module adds `order_notes` columns to:
- `quote` table (for cart-level notes)
- `sales_order` table (for order-level notes)

## Technical Details

- **GraphQL Resolver**: `MkMage\OrderNotes\Model\Resolver\OrderNotes`
- **Observer**: Saves notes from quote to order during order placement
- **Email Observer**: Includes notes in order emails

## Requirements

- Magento 2.3.x or higher
- GraphQL module enabled

## Frontend Integration

Order notes can be added:
- Via GraphQL API during checkout
- Through custom checkout forms
- Via PWA or mobile applications

## Support

For issues and questions, please contact the development team.
