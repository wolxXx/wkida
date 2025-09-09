# Database Migration Instructions

This directory contains SQL scripts for setting up and updating the database.

## Initial Setup

To set up the database for the first time, run:

```bash
mysql -u your_username -p < 01-create-database.sql
```

This will create the database, tables, and insert sample data.

## Migrations

### Adding Payment Method Column

If you already have an existing database, you need to add the payment_method column to the orders table. Run:

```bash
mysql -u your_username -p wkida_shop < 02-add-payment-method.sql
```

This migration adds the payment_method column to the orders table, which is required for storing the customer's selected payment method during checkout.