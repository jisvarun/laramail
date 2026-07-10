# Laravel Email Setup with Gmail SMTP & Queue Worker

This guide explains how to configure Gmail SMTP, send emails using Laravel Queues, and configure Queue Workers for both VPS and Shared Hosting.

---

# Prerequisites

- PHP 8.2+
- Laravel 10/11/12
- Composer
- Gmail Account
- Google App Password
- Queue Driver (Database)

---

# Step 1: Configure Gmail SMTP

Update your `.env` file.

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=yourgmail@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=yourgmail@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

> **Important**
>
> Do not use your Gmail account password.
>
> Use a Google App Password.

---

# Step 2: Create Mail Class

```bash
php artisan make:mail FormSubmittedMail
```

Example:

```php
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

public function envelope(): Envelope
{
    return new Envelope(
        subject: 'Form Submitted Successfully',
    );
}

public function content(): Content
{
    return new Content(
        view: 'emails.form-submitted',
        with: [
            'user' => $this->user,
        ],
    );
}
```

---

# Step 3: Create Email View

Create

```
resources/views/emails/form-submitted.blade.php
```

Example:

```blade
<!DOCTYPE html>
<html>
<head>
    <title>Form Submitted Successfully</title>
</head>
<body>

<h2>Hello {{ $user->name }},</h2>

<p>Thank you for submitting your form.</p>

<p>We have received your details successfully.</p>

</body>
</html>
```

---

# Step 4: Configure Queue

Set the queue driver.

```env
QUEUE_CONNECTION=database
```

Create queue table.

```bash
php artisan queue:table
```

Run migration.

```bash
php artisan migrate
```

---

# Step 5: Send Email

Instead of sending directly

```php
Mail::to($user->email)->send(new FormSubmittedMail($user));
```

Use queue

```php
Mail::to($user->email)->queue(new FormSubmittedMail($user));
```

or

```php
Mail::to($user->email)->later(
    now()->addSeconds(5),
    new FormSubmittedMail($user)
);
```

---

# Step 6: Local Development

Start queue worker.

```bash
php artisan queue:work
```

---

# Production Setup

## Option 1: VPS (Recommended)

### Install Supervisor

Ubuntu

```bash
sudo apt update
sudo apt install supervisor
```

Create configuration.

```bash
sudo nano /etc/supervisor/conf.d/laravel-worker.conf
```

Paste

```ini
[program:laravel-worker]

process_name=%(program_name)s_%(process_num)02d

command=php /var/www/project/artisan queue:work --sleep=3 --tries=3 --timeout=90

autostart=true

autorestart=true

stopasgroup=true

killasgroup=true

user=www-data

numprocs=1

redirect_stderr=true

stdout_logfile=/var/www/project/storage/logs/worker.log

stopwaitsecs=3600
```

Reload Supervisor.

```bash
sudo supervisorctl reread
```

```bash
sudo supervisorctl update
```

```bash
sudo supervisorctl start laravel-worker:*
```

Check status.

```bash
sudo supervisorctl status
```

Restart workers after deployment.

```bash
php artisan queue:restart
```

---

## Laravel Scheduler (Cron)

Laravel Scheduler should run every minute.

Edit crontab.

```bash
crontab -e
```

Add

```cron
* * * * * cd /var/www/project && php artisan schedule:run >> /dev/null 2>&1
```

---

# Shared Hosting (cPanel)

If Supervisor is unavailable, create a Cron Job.

```cron
* * * * * cd /home/username/public_html/project && php artisan queue:work --stop-when-empty >> /dev/null 2>&1
```

Alternatively, use the scheduler.

```cron
* * * * * cd /home/username/public_html/project && php artisan schedule:run >> /dev/null 2>&1
```

---

# Queue Commands

Run worker

```bash
php artisan queue:work
```

Listen for jobs

```bash
php artisan queue:listen
```

Restart workers

```bash
php artisan queue:restart
```

Retry failed jobs

```bash
php artisan queue:retry all
```

View failed jobs

```bash
php artisan queue:failed
```

Clear failed jobs

```bash
php artisan queue:flush
```

---

# Useful Artisan Commands

Clear cache

```bash
php artisan optimize:clear
```

Clear config

```bash
php artisan config:clear
```

Cache config

```bash
php artisan config:cache
```

Cache routes

```bash
php artisan route:cache
```

Cache views

```bash
php artisan view:cache
```

---

# Best Practices

- Use Queue instead of `send()` for emails.
- Use Supervisor on VPS.
- Use Cron only for `schedule:run`.
- Restart queue workers after every deployment using:

```bash
php artisan queue:restart
```

- Never expose your Gmail password.
- Always use a Google App Password.
- Store mail credentials only in the `.env` file.
- Monitor `storage/logs/laravel.log` for errors.

---

# Production Architecture

```
User
   │
   ▼
Submit Form
   │
   ▼
Controller
   │
   ▼
Queue Job (Database)
   │
   ▼
Queue Worker (Supervisor)
   │
   ▼
Laravel Mail
   │
   ▼
Gmail SMTP
   │
   ▼
Recipient Email
```

---

# Troubleshooting

### Email not sending

- Check `.env` mail configuration.
- Verify Google App Password.
- Run:

```bash
php artisan config:clear
php artisan cache:clear
```

---

### Queue not processing

Run

```bash
php artisan queue:work
```

Check Supervisor status

```bash
sudo supervisorctl status
```

---

### Failed Jobs

View failed jobs

```bash
php artisan queue:failed
```

Retry

```bash
php artisan queue:retry all
```

---

# References

- Laravel Mail
- Laravel Queues
- Laravel Scheduler
- Supervisor Documentation
- Google App Password Documentation