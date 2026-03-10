# MkMage ContactUsGraphQl Module

## Overview
This module extends Magento's contact us functionality by providing GraphQL API endpoints for submitting contact form inquiries. It allows frontend applications (mobile apps, PWA, headless commerce) to submit contact form data through GraphQL mutations.

## Use Cases

### 1. Headless Commerce Integration
- **Scenario**: Building a headless Magento storefront with React/Vue/Angular
- **Use Case**: Submit contact form inquiries directly from the frontend application without page reloads
- **Benefit**: Seamless user experience with modern frontend frameworks

### 2. Mobile App Integration
- **Scenario**: Native iOS/Android mobile applications
- **Use Case**: Allow users to contact support directly from the mobile app
- **Benefit**: Consistent API interface across all platforms

### 3. PWA (Progressive Web App) Support
- **Scenario**: Building a Progressive Web App for Magento
- **Use Case**: Submit contact inquiries without full page navigation
- **Benefit**: Improved performance and user experience

### 4. Multi-Channel Customer Support
- **Scenario**: Integrating with third-party customer support systems
- **Use Case**: Forward contact form submissions to external CRM or helpdesk systems
- **Benefit**: Centralized customer inquiry management

## Installation

1. Copy the module to `app/code/MkMage/ContactUsGraphQl`
2. Enable the module:
   ```bash
   php bin/magento module:enable MkMage_ContactUsGraphQl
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

## GraphQL Usage

### Mutation: submitContactForm

```graphql
mutation {
  submitContactForm(
    name: "John Doe"
    email: "john@example.com"
    telephone: "+1234567890"
    comment: "I have a question about my order"
  ) {
    success
    message
  }
}
```

## Configuration

The module uses Magento's default contact form configuration:
- **Stores > Configuration > General > Contacts**
- Configure email recipients and email templates
- Enable/disable contact form

## Requirements

- Magento 2.3.x or higher
- GraphQL module enabled

## Support

For issues and questions, please contact the development team.
