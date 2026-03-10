# MkMage PopularitySort Module

## Overview
This module automatically calculates and updates product popularity based on the total quantity of products ordered across all orders. It adds a popularity attribute to products that can be used for sorting and filtering products in catalog listings.

## Use Cases

### 1. Best Sellers Display
- **Scenario**: Show best-selling products on homepage or category pages
- **Use Case**: Sort products by popularity to display top sellers
- **Benefit**: Increased sales of popular products

### 2. Product Recommendations
- **Scenario**: Recommend products to customers
- **Use Case**: Use popularity data to suggest trending products
- **Benefit**: Improved cross-selling and upselling

### 3. Inventory Management
- **Scenario**: Managing stock levels based on demand
- **Use Case**: Identify popular products that need higher stock levels
- **Benefit**: Better inventory planning and reduced stockouts

### 4. Marketing Campaigns
- **Scenario**: Creating promotional campaigns
- **Use Case**: Target popular products for marketing campaigns
- **Benefit**: Higher campaign conversion rates

### 5. Category Page Sorting
- **Scenario**: Allowing customers to sort by popularity
- **Use Case**: Add "Sort by Popularity" option in category pages
- **Benefit**: Better product discovery and user experience

### 6. Analytics & Reporting
- **Scenario**: Understanding product performance
- **Use Case**: Track product popularity trends over time
- **Benefit**: Data-driven product decisions

## Installation

1. Copy the module to `app/code/MkMage/PopularitySort`
2. Enable the module:
   ```bash
   php bin/magento module:enable MkMage_PopularitySort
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

The module automatically updates product popularity when:
- An order is placed (`sales_order_place_after` event)
- Calculates total quantity ordered for each product
- Updates the `popularity` attribute on products

## Features

- **Automatic Calculation**: Updates popularity automatically on order placement
- **Store-Specific**: Tracks popularity per store
- **Real-Time Updates**: Popularity updated immediately after order placement
- **Product Attribute**: Adds `popularity` attribute to products

## Database Schema

The module adds a `popularity` attribute to products that stores the total quantity ordered.

## Technical Details

- **Observer**: `MkMage\PopularitySort\Observer\PopularityCount`
- **Event**: `sales_order_place_after`
- **Plugin**: `MkMage\PopularitySort\Plugin\PopularityCount`
- **Setup Patches**: 
  - Adds popularity attribute
  - Configures attribute settings

## Usage in Frontend

### Sort Products by Popularity

```php
$collection = $productCollectionFactory->create();
$collection->addAttributeToSelect('*');
$collection->addAttributeToSort('popularity', 'DESC');
```

### Display Popularity in Product Listing

```xml
<attribute name="popularity" />
```

## Requirements

- Magento 2.3.x or higher

## Configuration

The popularity attribute is automatically created during module installation. No additional configuration is required.

## Performance Considerations

- Popularity is calculated on order placement (synchronous)
- For high-volume stores, consider implementing async processing
- Popularity calculation includes all historical orders

## Support

For issues and questions, please contact the development team.
