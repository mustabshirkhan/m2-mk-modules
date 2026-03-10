# MkMage CustomerOverride Module

## Overview
This module automatically updates the customer's `updated_at` timestamp whenever a customer address is modified. This ensures accurate tracking of customer data changes and helps maintain data integrity across the system.

## Use Cases

### 1. Customer Data Synchronization
- **Scenario**: Integrating Magento with external systems (CRM, ERP, etc.)
- **Use Case**: Track when customer information was last modified for sync purposes
- **Benefit**: Efficient incremental data synchronization

### 2. Audit Trail & Compliance
- **Scenario**: Maintaining records of customer data changes
- **Use Case**: Accurate timestamps for customer data modifications
- **Benefit**: Compliance with data protection regulations

### 3. Customer Activity Tracking
- **Scenario**: Understanding customer engagement patterns
- **Use Case**: Identify active customers based on recent address updates
- **Benefit**: Better customer segmentation and marketing

### 4. Data Integrity
- **Scenario**: Ensuring customer records reflect latest changes
- **Use Case**: Automatic timestamp updates prevent stale data
- **Benefit**: Reliable customer data across all systems

### 5. Reporting & Analytics
- **Scenario**: Generating customer activity reports
- **Use Case**: Accurate last update timestamps for reporting
- **Benefit**: Reliable analytics and business intelligence

## Installation

1. Copy the module to `app/code/MkMage/Customeroverride`
2. Enable the module:
   ```bash
   php bin/magento module:enable MkMage_Customeroverride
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

The module listens to the `customer_address_save_after` event and automatically updates the customer's `updated_at` field whenever an address is saved. This happens transparently without requiring any configuration.

## Technical Details

- **Event**: `customer_address_save_after`
- **Observer**: `MkMage\Customeroverride\Observer\UpdateCustomer`
- **Action**: Updates customer `updated_at` timestamp

## Requirements

- Magento 2.3.x or higher

## Support

For issues and questions, please contact the development team.
