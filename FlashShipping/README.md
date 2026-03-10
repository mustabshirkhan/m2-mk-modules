# MkMage FlashShipping Module

## Overview
This module integrates Magento with Flash Shipping API, providing real-time shipping rate calculations, order tracking, label printing, and warehouse management. It enables merchants to offer competitive shipping rates and streamline their shipping operations.

## Use Cases

### 1. Real-Time Shipping Rate Calculation
- **Scenario**: Display accurate shipping costs at checkout
- **Use Case**: Calculate shipping rates based on cart weight, dimensions, and destination
- **Benefit**: Transparent pricing and reduced cart abandonment

### 2. Order Fulfillment Automation
- **Scenario**: Automating shipping label generation
- **Use Case**: Automatically generate shipping labels when orders are placed
- **Benefit**: Faster order processing and reduced manual work

### 3. Multi-Warehouse Management
- **Scenario**: Managing inventory across multiple warehouse locations
- **Use Case**: Select optimal warehouse based on shipping destination
- **Benefit**: Reduced shipping costs and faster delivery

### 4. Order Tracking
- **Scenario**: Providing customers with real-time order tracking
- **Use Case**: Track shipments and provide tracking information to customers
- **Benefit**: Improved customer satisfaction and reduced support inquiries

### 5. Pickup Notification
- **Scenario**: Coordinating with shipping carriers for pickup
- **Use Case**: Automatically notify carriers when orders are ready for pickup
- **Benefit**: Streamlined logistics operations

### 6. Shipping Label Email
- **Scenario**: Distributing shipping labels to warehouse staff
- **Use Case**: Automatically email shipping labels to designated recipients
- **Benefit**: Efficient label distribution and printing

## Installation

1. Copy the module to `app/code/MkMage/FlashShipping`
2. Enable the module:
   ```bash
   php bin/magento module:enable MkMage_FlashShipping
   ```
3. Run setup upgrade:
   ```bash
   php bin/magento setup:upgrade
   ```
4. Configure shipping method:
   - Navigate to **Stores > Configuration > Sales > Shipping Methods > Flash Shipping**
   - Enter API credentials (Merchant ID, Password, API URL)
   - Configure shipping settings
5. Compile DI:
   ```bash
   php bin/magento setup:di:compile
   ```

## Features

- **GraphQL API Integration**: Get shipping rates via GraphQL
- **Shipping Carrier**: Magento shipping method integration
- **Order Tracking**: Track shipments and display tracking information
- **Label Printing**: Generate and email shipping labels
- **Warehouse Management**: Manage multiple warehouse locations
- **Pickup Notifications**: Automated carrier pickup requests
- **Cron Jobs**: Automated label email and pickup notifications

## GraphQL Usage

### Query: getFlashShippingRate

```graphql
query {
  getFlashShippingRate(cart_id: "your_cart_id") {
    cart_id
    total_weight
    freight_rate
  }
}
```

## Configuration

### Shipping Method Configuration
- **Stores > Configuration > Sales > Shipping Methods > Flash Shipping**
- API URL
- Merchant ID
- Merchant Password
- Cent Value (for currency conversion)

### Cron Configuration
- **Stores > Configuration > Advanced > System > Cron**
- Configure cron schedules for:
  - Label email sending
  - Pickup notifications

## Admin Features

- View shipping information in order details
- Print shipping labels
- Track orders
- Manage warehouses

## Requirements

- Magento 2.3.x or higher
- Flash Shipping API account
- GraphQL module enabled

## API Integration

The module integrates with Flash Shipping API for:
- Rate calculation
- Label generation
- Order tracking
- Warehouse management
- Pickup scheduling

## Support

For issues and questions, please contact the development team or Flash Shipping support.
