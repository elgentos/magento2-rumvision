# Elgentos RUMvision Frontend implementation module

    composer require elgentos/magento2-rumvision

 - [Main Functionalities](#markdown-header-main-functionalities)
 - [Installation](#markdown-header-installation)
 - [Configuration](#markdown-header-configuration)


## Main Functionalities
Magento2 extension for the frontend implementation of RUMvision. You can find more information about rumvision on this page: https://www.rumvision.com/.

This module also adds page-type meta tags to help categorize different page types:
- `home` - Homepage
- `cms` - CMS pages
- `product-detail` - Product detail pages
- `product-listing` - Category/product listing pages
- `cart` - Shopping cart page
- `checkout` - Checkout page
- `success` - Order success page
- `search` - Search results page
- `account` - Customer account pages

By these meta tags the RUMvision tool can automatically categorize the pages and show them in the correct dashboard.

Ofcourse its also possible to add custom types by adding the meta tag yourself in the head of the page like this:

    <head>
        <meta name="page-type" content="VALUE"/>
    </head>

## Installation
 - Install the module composer by running `composer(2) require elgentos/magento2-rumvision`
 - enable the module by running `php bin/magento module:enable Elgentos_Rumvision`
 - apply database updates by running `php bin/magento setup:upgrade`\*
 - Flush the cache by running `php bin/magento cache:flush`

## Configuration
Next is to set the correct database settings for the module. From RUMvision you need the TrackingID and the hostname configured in the tool at: https://insights.rumvision.com

- Go to: `Stores > Configuration > Elgentos > RUMvision`
- Enabled the frontend implementation
- Set the Tracking ID
- Set the hostname

Set this in the backend of magento:

![image](https://user-images.githubusercontent.com/5089604/222476330-62a2d3df-b91c-4311-946a-0fb2137b778c.png)

### URL pre-check and Content Security Policy

The inline script contains a pre-check that skips loading RUMvision on pages that match none of your RUMvision templates. That check uses `eval()`, so it needs `'unsafe-eval'` in your Content Security Policy (see the [RUMvision docs](https://www.rumvision.com/help-center/monitoring/getting-started/install-the-snippet/#content-security)).

Configure it at `Stores > Configuration > Elgentos > RUMvision > General > URL Pre-check`:

| Option | Behaviour | When to use |
|---|---|---|
| Enabled on all pages (default) | The pre-check runs everywhere, as before | No strict CSP |
| Disabled (no eval) | The pre-check is left out of the output; RUMvision always loads | RUMvision tracks all pages, or the whole site runs a strict CSP |
| Enabled, except on selected pages | The pre-check is left out on the full action names in *Skip Pre-check On* (default `checkout_index_index`) | A strict CSP on specific pages only, such as the checkout |

The decision is made server-side per full action name, so it also works with store codes in the URL and custom checkout URLs. Flush the full page cache after changing it.

Output will be this script in the `before.body.end` container.

![image](https://user-images.githubusercontent.com/5089604/222476703-417395cc-4bd6-4025-b3ef-98ee10019130.png)
