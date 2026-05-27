# Specification: Table Annotator

## Goal
A web application for managing workspaces and data projects. Users can import tabular data from CSV/JSON files, view and filter the data, add annotations to rows or cells, accept/reject annotations, and export data.

## Stack
PHP 8.2, MariaDB/MySQL, HTML, CSS, Vanilla JS, Docker.

## Functional requirements
1. Authentication with admin and user roles.
2. Workspace CRUD minimum: create/list/open.
3. Project CRUD minimum: create/list/open within workspace.
4. Import CSV and JSON as database-backed tables.
5. Table viewer with simple search/filter.
6. Annotation by row and by cell.
7. Annotation status: draft, accepted, rejected.
8. Export table as CSV and JSON.
9. Simple rollback: delete latest import batch.

## Non-functional requirements
1. Easy configuration through .env.
2. Dockerized local run.
3. Clear structure and separation of concerns.
4. README with run instructions and sample accounts.
5. SQL schema and seed data.

## Future work
XLS/XML import, JOIN/UNION UI builder, advanced rollback, user permissions per workspace, report generation.
