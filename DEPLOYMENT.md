# Deployment guide

## Before going live

1. **Environment**
   - Set `APP_ENV=production` and `APP_DEBUG=false`.
   - Set `APP_URL` to your production URL.
   - Generate a new `APP_KEY` if needed: `php artisan key:generate`.

2. **Mail**
   - Configure `MAIL_*` in `.env` (SMTP or your provider). Order confirmation and contact form emails use this.
   - Set `MAIL_FROM_ADDRESS` and `MAIL_FROM_NAME` to your support/sender address.

3. **Database**
   - Run migrations: `php artisan migrate --force`.
   - Seed if required (e.g. admin user, categories).

4. **Assets**
   - Build frontend: `npm run build`.
   - Ensure `storage` and `bootstrap/cache` are writable.

5. **Optional: queues**
   - If you switch to `QUEUE_CONNECTION=database`, run `php artisan queue:work` (or use a process manager like Supervisor) so order/contact emails are sent from the queue.

6. **Security**
   - The `/data-check` route returns 404 when `APP_ENV` is not `local` and `APP_DEBUG` is false. Keep it that way in production.

## Quick checklist

- [ ] `APP_DEBUG=false`, `APP_ENV=production`
- [ ] `MAIL_*` configured and tested
- [ ] Migrations run
- [ ] `npm run build` and writable storage/cache
- [ ] Queue worker running if using queues
