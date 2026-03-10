# MkMage CustomerIP Module

## Overview
This module extends Magento's customer visitor tracking functionality by logging and displaying customer IP addresses in the admin panel. It provides GraphQL API endpoints to track and retrieve customer IP information, enhancing security and customer analytics capabilities.

## Use Cases

### 1. Security & Fraud Prevention
- **Scenario**: Identifying suspicious account activity or potential fraud
- **Use Case**: Track IP addresses of customers logging in from different locations
- **Benefit**: Detect unauthorized access attempts and protect customer accounts

### 2. Customer Analytics
- **Scenario**: Understanding customer geographic distribution
- **Use Case**: Analyze customer IP addresses to determine primary markets
- **Benefit**: Data-driven decisions for marketing and inventory management

### 3. Compliance & Audit Trail
- **Scenario**: Meeting regulatory requirements for data tracking
- **Use Case**: Maintain IP address logs for customer activities
- **Benefit**: Compliance with data protection regulations

### 4. Customer Support Enhancement
- **Scenario**: Assisting customers with account-related issues
- **Use Case**: View customer IP history to verify account ownership
- **Benefit**: Faster resolution of account security concerns

### 5. Geographic Targeting
- **Scenario**: Customizing store experience based on location
- **Use Case**: Use IP addresses to show region-specific content or pricing
- **Benefit**: Personalized shopping experience

## Installation

1. Copy the module to `app/code/MkMage/Customerip`
2. Enable the module:
   ```bash
   php bin/magento module:enable MkMage_Customerip
   ```
3. Run setup upgrade:
   ```bash
   php bin/magento setup:upgrade
   ```
4. Compile DI:
   ```bash
   php bin/magento setup:di:compile
   ```

## Features

- **IP Address Logging**: Automatically logs customer IP addresses when they visit the store
- **Admin Panel Display**: View IP addresses in the "Now Online" customers grid
- **GraphQL API**: Set and retrieve customer IP information via GraphQL
- **Store Configuration**: Enable/disable module functionality per store

## GraphQL Usage

### Mutation: setCustomerIp

```graphql
mutation {
  setCustomerIp(
    input: {
      customer_email: "customer@example.com"
      ip: "192.168.1.1"
    }
  ) {
    visitor {
      visitor_id
      customer_id
      customer_ip
    }
  }
}
```

### Query: Store Config

```graphql
query {
  storeConfig {
    customerip_module_enable
  }
}
```

## Admin Configuration

Navigate to **Stores > Configuration > Customer > CustomerIP** to:
- Enable/disable IP tracking
- Configure IP logging behavior

## Requirements

- Magento 2.3.x or higher
- GraphQL module enabled

## Database Schema

The module extends the `customer_visitor` table to store IP addresses.

## Support

For issues and questions, please contact the development team.
