# Symfony Invoicing

![Symfony](https://img.shields.io/badge/Symfony-7.0-000000?style=flat&logo=symfony)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php)
![Doctrine](https://img.shields.io/badge/Doctrine-ORM-blue)
![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?logo=docker)

A Symfony 7 invoicing system with Doctrine ORM and PDF generation.

## Features

- **Symfony 7** framework
- **Doctrine ORM** with MySQL/PostgreSQL
- **Invoice management** with lines (items)
- **PDF generation** service
- **REST API** endpoints
- **Docker** development environment

## Entities

### Invoice
| Field        | Type     |
|-------------|----------|
| id          | integer  |
| number      | string   |
| customerName| string   |
| total       | float    |
| status      | string   |
| createdAt   | datetime |

### InvoiceLine
| Field       | Type     |
|-------------|----------|
| id          | integer  |
| description | string   |
| quantity    | integer  |
| unitPrice   | float    |
| total       | float    |
| invoice     | relation |

## API Endpoints

| Method | URL                    | Action       |
|--------|------------------------|--------------|
| GET    | /api/invoices          | List all     |
| GET    | /api/invoices/{id}     | Show one     |
| POST   | /api/invoices          | Create       |

## Quick Start

```bash
make setup
make serve
```

## License

MIT
