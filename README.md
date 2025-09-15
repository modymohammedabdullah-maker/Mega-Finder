# Mega Finder

Mega Finder is a PHP project skeleton for scanning software repositories (OldVersion, Uptodown, Internet Archive, Wayback Machine, ...) and downloading matched packages to your server.

Features
- Modular "scraper" interface so you can add sources
- Download manager for saving files to disk
- Simple web UI entry (public/index.php)
- Docker and docker-compose for local testing
- Example PHPUnit test

Important notes
- Scrapers include basic HTTP calls and placeholder parsing logic — inspect and adapt each scraper to the real target site's pages and APIs.
- Respect each source's terms of service and robots.txt. Use throttling and appropriate headers.
- Consider adding authentication, rate-limits, proxies, file integrity checks, and virus scanning before serving or executing downloaded binaries.

Quickstart
1. Copy files into a repository.
2. Run: composer install
3. Configure .env (copy from .env.example)
4. Start with PHP built-in server for development:
   cd public && php -S 0.0.0.0:8080
5. For scheduled scanning, run scripts/cron-download.php via cron or a container.

What I included
- composer.json (Guzzle, Dotenv)
- Dockerfile + docker-compose.yml
- src/ with interfaces, scrapers, DownloadManager, Scanner
- public/index.php (basic UI)
- scripts/cron-download.php (example cron script)
- tests/ (basic PHPUnit test)

Extend next
- Implement specific selectors/parsers for each source
- Add persistent DB (MySQL/Postgres) to index results
- Add logging, metrics, retry/backoff
- Add safety checks (file size limits, file types, sandboxing)