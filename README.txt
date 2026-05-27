Table Annotator - exam project MVP
Authors: Pavel Petkov, Slavi Rezashki
Faculty numbers: 0MI0600302, 6MI0600339

Description:
Web system for workspaces, data projects, CSV/JSON import, table preview, filtering, annotations, accepting/rejecting annotations, export to CSV/JSON, and simple rollback of the last import batch.

Tech stack:
- PHP 8.2 without framework
- MariaDB/MySQL
- HTML/CSS/Vanilla JavaScript
- Docker Compose

Run:
1. Copy .env.example to .env if needed.
2. Start the project:
   docker compose up --build
3. Open:
   http://localhost:8080

Demo accounts:
admin@example.com / password
user@example.com / password

Sample files:
storage/uploads/sample_people.csv
storage/uploads/sample_products.json

Archive contents:
app/ - PHP application code
public/ - web root, CSS, JS
database/ - schema.sql and seed.sql
storage/ - uploads and exports folders
docs/ - project documentation notes
docker-compose.yml, Dockerfile, .env.example

Known limitations:
- XLS/XML import is planned as future work.
- JOIN/UNION builder is planned as future work.
- Rollback currently removes the last import batch.
