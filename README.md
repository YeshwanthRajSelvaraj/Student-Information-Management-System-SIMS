# Student information system

A PHP and MySQL demo for adding, listing, filtering and editing student records. The active pages are in `public/` so no ZIP extraction is needed. Use PHP 8 with mysqli and mysqlnd, a MySQL server and a local development database named `sims`.

## Run locally

```sh
git clone https://github.com/YeshwanthRajSelvaraj/Student-Information-Management-System-SIMS.git
cd Student-Information-Management-System-SIMS
mysql -u YOUR_LOCAL_USER -p sims < schema.sql
export SIMS_DB_USER=YOUR_LOCAL_USER
# Set SIMS_DB_PASSWORD in your local environment when required.
php -S 127.0.0.1:8080 -t public
```

Replace YOUR_LOCAL_USER with a local MySQL user that can create the table and read and write rows. The example uses a POSIX shell. Set `SIMS_DB_HOST` and `SIMS_DB_NAME` to override the defaults of 127.0.0.1 and sims. The app reads process environment variables directly.

## Verify the flow

Open [localhost:8080](http://localhost:8080), add a fictional student, search by name and edit the course. Reload to confirm persistence. The browser downloads Bootstrap from a CDN.

```mermaid
flowchart LR
    List[index.php] --> Add[add.php]
    List --> Edit[update.php]
    Add --> DB[(MySQL students)]
    Edit --> DB
    DB --> List
```

The project demonstrates local form handling without authentication. Keep it on loopback and use synthetic records. Original ZIP archives remain for reference. The public directory includes the extracted forms with output escaping and a new environment-based configuration.

---

If you find this project useful, please consider giving it a ⭐ star!
