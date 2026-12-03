# Translations

WordPress loads translations for the `wholefeed-customer-reviews` text domain by itself. Put
`wholefeed-customer-reviews-{locale}.mo` files (for example `wholefeed-customer-reviews-de_DE.mo`) in
`wp-content/languages/plugins/`; translations made on translate.wordpress.org
arrive there automatically.

To generate a fresh template:

```bash
wp i18n make-pot . languages/wholefeed-customer-reviews.pot --exclude=vendor
```
