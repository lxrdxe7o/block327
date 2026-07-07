# block327 — Localized Academic Certificate Verification System

A zero-trust, tamper-proof digital certificate issuance and verification platform. Universities issue certificates by recording their SHA-256 hash in a local MySQL ledger; recruiters verify certificates by re-hashing the PDF and checking the ledger. No cloud, no blockchain, no third-party dependency — just a MySQL database and a vanilla PHP backend.

## How It Works

```
Issuance (University Registrar)
  ┌─────────────────────┐     ┌──────────────────┐     ┌──────────────────┐
  │ Upload PDF +        │────>│ SHA-256 hash     │────>│ Store hash +     │
  │ student metadata    │     │ (PDF discarded)  │     │ metadata in MySQL│
  └─────────────────────┘     └──────────────────┘     └──────────────────┘

Verification (Recruiter / Employer)
  ┌─────────────────────┐     ┌──────────────────┐     ┌──────────────────┐
  │ Upload PDF          │────>│ SHA-256 hash     │────>│ Query ledger     │
  │                     │     │ (PDF discarded)  │     │ → match = valid  │
  └─────────────────────┘     └──────────────────┘     │ → no match =     │
                                                        │   tamper alert   │
                                                        └──────────────────┘
```

The uploaded PDF is hashed and immediately deleted — the server never stores the document itself. A certificate's integrity is proven by hash comparison alone.

## Project Structure

```
block327/
├── index.php            — Public verification portal (drag-and-drop, AJAX)
├── dashboard.php        — Institutional issuance dashboard
├── issue_handler.php    — Backend: hash generation + ledger insertion
├── verify_handler.php   — Backend: hash comparison + verification result
├── db.php               — PDO MySQL connection (configurable)
├── schema.sql           — MySQL schema for the `certificates` table
├── style.css            — Dark-theme UI (Inter font, gradients, animations)
├── PLAN.md              — Implementation plan and design decisions
├── proposal.pdf         — Original project proposal
└── .gitignore
```

## Requirements

- **Web server**: Apache / Nginx with PHP 8.0+
- **Database**: MySQL 5.7+ or MariaDB 10.3+
- **PHP extensions**: `pdo_mysql`, `fileinfo` (for MIME validation)

## Setup

```bash
# 1. Create the database
mysql -u root < schema.sql

# 2. Configure database credentials in db.php
#    (default: root@127.0.0.1, no password, database 'nosh_softdev')

# 3. Drop files into your web root (e.g. XAMPP htdocs/)
cp * /path/to/htdocs/
```

## Usage

### Issue a Certificate

1. Open `dashboard.php` in your browser
2. Enter student name, degree, and issuance date
3. Upload the PDF certificate
4. On success, the hash is recorded in the ledger and the uploaded PDF is deleted

### Verify a Certificate

1. Open `index.php` in your browser
2. Drag and drop a PDF certificate onto the upload zone
3. The system returns the certificate metadata if authentic, or a **Tamper Alert** if the hash doesn't match the ledger

## Philosophy

- **Zero trust**: Not even the issuing server can alter a certificate after registration without breaking the hash
- **Privacy by design**: No certificate content is ever stored — only its hash
- **No dependencies**: Pure PHP + MySQL, no frameworks, no external APIs, no cloud services
- **Drop-in deployment**: Works out of the box in any standard LAMP/XAMPP environment

## Security Notes

- The uploaded PDF is **immediately deleted** after hashing — the server never retains the document
- SHA-256 collision resistance makes it computationally infeasible to produce a different document with the same hash
- The system does not authenticate users — add your own authentication layer around `dashboard.php` for production use
- Consider HTTPS in production to protect the hash and metadata in transit

## License

MIT — see [LICENSE](LICENSE).
