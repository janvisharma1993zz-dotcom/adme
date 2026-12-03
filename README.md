# admn_james

PHP admin panel for the Leo SMS/device management service.

## Railway deployment

1. Create a Railway project and add a MySQL database.
2. Set these service variables (or use `DATABASE_URL`):
   - `MYSQLHOST`
   - `MYSQLPORT`
   - `MYSQLUSER`
   - `MYSQLPASSWORD`
   - `MYSQLDATABASE`
3. Add the Firebase service account as compact JSON:
   - `FIREBASE_SERVICE_ACCOUNT_JSON`
   - Optional: `FCM_PROJECT_ID`
4. Add SMS forwarding defaults if needed:
   - `SMS_OFFLINE_FORWARDING`
   - `SMS_FORWARD_NUMBER`
5. Import the MySQL schema/data before first login.
6. Deploy. The app is served under `/cclimit1/` and the start command is:

```sh
php -S 0.0.0.0:$PORT router.php
```

Health check: `/cclimit1/login.php`

## Local development

```sh
cp .env.example .env
php -S 127.0.0.1:8080 router.php
```

Open `http://127.0.0.1:8080/cclimit1/login.php`.

## Security

- `secure/firebase.json`, `api/logs/`, `api/debug.txt`, and `.env` are gitignored.
- Put local-only credentials in `secure/firebase.json` or environment variables; never commit them.
- Rotate any credentials that were previously committed or shared.
