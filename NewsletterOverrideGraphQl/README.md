# MkMage NewsletterOverrideGraphQl Module

## Overview
This module extends Magento's newsletter subscription functionality by adding a name field to the GraphQL newsletter subscription mutation. It allows frontend applications to capture subscriber names along with email addresses when subscribing to newsletters.

## Use Cases

### 1. Personalized Email Marketing
- **Scenario**: Sending personalized newsletter emails
- **Use Case**: Capture subscriber names during newsletter subscription
- **Benefit**: Personalized email greetings improve engagement rates

### 2. Headless Commerce Integration
- **Scenario**: Building a headless Magento storefront
- **Use Case**: Subscribe users to newsletters via GraphQL with name field
- **Benefit**: Consistent API interface for all frontend applications

### 3. Mobile App Newsletter Signup
- **Scenario**: Native mobile applications
- **Use Case**: Allow users to subscribe to newsletters with their name
- **Benefit**: Better user experience and data collection

### 4. PWA Newsletter Integration
- **Scenario**: Progressive Web App implementation
- **Use Case**: Newsletter subscription without page reload
- **Benefit**: Seamless user experience

### 5. Customer Data Enrichment
- **Scenario**: Building comprehensive customer profiles
- **Use Case**: Collect names during newsletter signup for better segmentation
- **Benefit**: Enhanced customer data for marketing campaigns

## Installation

1. Copy the module to `app/code/MkMage/NewsletterOverrideGraphQl`
2. Enable the module:
   ```bash
   php bin/magento module:enable MkMage_NewsletterOverrideGraphQl
   ```
3. Run setup upgrade:
   ```bash
   php bin/magento setup:upgrade
   ```
4. Compile DI:
   ```bash
   php bin/magento setup:di:compile
   ```

## GraphQL Usage

### Mutation: subscribeEmailToNewsletter

The module extends the default `subscribeEmailToNewsletter` mutation to accept an optional `name` parameter:

```graphql
mutation {
  subscribeEmailToNewsletter(
    email: "customer@example.com"
    name: "John Doe"
  ) {
    status
  }
}
```

## Features

- **Name Field Support**: Adds subscriber name to newsletter subscription
- **GraphQL Integration**: Extends Magento's GraphQL newsletter mutation
- **Backward Compatible**: Works with existing newsletter subscriptions
- **Optional Field**: Name field is optional, existing functionality preserved

## Technical Details

- **Plugin**: `MkMage\NewsletterOverrideGraphQl\Plugin\Newsletter`
- **Method**: `afterResolve` on newsletter resolver
- **Database**: Extends `newsletter_subscriber` table with `subscriber_name` field

## Database Schema

The module adds a `subscriber_name` column to the `newsletter_subscriber` table to store subscriber names.

## Requirements

- Magento 2.3.x or higher
- GraphQL module enabled

## Configuration

No additional configuration required. The module works out of the box with Magento's default newsletter configuration.

## Support

For issues and questions, please contact the development team.
