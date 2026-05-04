# Symfony Invoicing

![Symfony](https://img.shields.io/badge/Symfony-7.0-000000?style=for-the-badge&logo=symfony)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php)
![Doctrine](https://img.shields.io/badge/Doctrine-ORM-4B8BBE?style=for-the-badge)
![Pest](https://img.shields.io/badge/Pest-Tested-CC3534?style=for-the-badge)
![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker)
![Hexagonal](https://img.shields.io/badge/Hexagonal-Architecture-58A6FF?style=for-the-badge)

## 💰 Full-Featured Invoicing System

A professional **invoicing application** built with **Symfony 7**, **hexagonal architecture**, and **clean code principles**. Demonstrates production-ready patterns for domain-driven design, PDF generation, and automated invoice workflows.

## ✨ Features

| Feature | Details |
|---|---|
| 📄 **Invoice CRUD** | Create, view, update, cancel invoices with full audit trail |
| 🖨️ **PDF Export** | Professional PDF generation via Twig templating |
| 🔢 **Auto-numbering** | Sequential invoice numbers with configurable format (INV-YYYY-NNNN) |
| 👥 **Client Management** | Client registry with contact info and invoice history |
| 📊 **Dashboard** | Invoice summary, overdue alerts, monthly statistics |
| 🔒 **Authentication** | Symfony Security with user roles |
| 🧪 **Full Test Suite** | Pest feature + unit tests for all layers |

## 🏗️ Hexagonal Architecture

```
src/
├── Domain/                    # Enterprise business rules
│   ├── Entity/                # Invoice, Client, LineItem
│   ├── ValueObject/           # Money, InvoiceNumber, Address
│   ├── Repository/            # Interfaces (ports)
│   └── Service/               # Domain services
├── Application/               # Application business rules
│   ├── UseCase/               # CreateInvoice, GeneratePdf, CancelInvoice
│   └── DTO/                   # Data transfer objects
├── Infrastructure/            # Adapters (DB, filesystem, mail)
│   ├── Persistence/           # Doctrine implementations
│   ├── PdfGenerator/          # Twig-based PDF engine
│   └── Mailer/                # Email invoice delivery
└── UI/                        # Controllers & CLI
    ├── Controller/Api/        # REST API endpoints
    ├── Controller/Web/        # Web interface
    └── Command/               # CLI commands (invoice:generate, etc.)
```

## 🚦 Quick Start

```bash
# Clone and set up
git clone https://github.com/joalvarezweingartt/symfony-invoicing.git
cd symfony-invoicing

# Start with Docker
make setup

# Run tests
make test

# Generate sample data
make fixtures

# Open in browser
open http://localhost:8080
```

## 🔧 Makefile Commands

```bash
make setup       # Docker build + deps + DB + migrations
make test        # Pest test suite
make fixtures    # Load demo data
make migrate     # Run Doctrine migrations
make shell       # PHP container shell
```

## 🛠️ Tech Stack

| Technology | Purpose |
|---|---|
| Symfony 7 | Application framework |
| Doctrine ORM | Database persistence |
| Twig | PDF and HTML rendering |
| Pest PHP | Testing framework |
| Docker | Development environment |
| MySQL/PostgreSQL | Database (configurable) |
| Bootstrap 5 | Admin UI |

## 📄 License

MIT

---

**Built by [José Antonio Álvarez](https://github.com/joalvarezweingartt)** · Neuraldev LLC
