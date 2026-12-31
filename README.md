# JP Randhawa, real estate website

Laravel 12, Blade, Tailwind CSS 4, MySQL, Swiper and Leaflet. No login, blog, team page or admin panel.

## Run it on your computer

You need PHP 8.2 or newer (the version in XAMPP is fine), Composer, Node.js 22 or newer, and MySQL.

1. Start MySQL in the XAMPP control panel and create an empty database called `realestate` in phpMyAdmin.
2. Open a terminal in the folder that contains `composer.json` and run these one at a time. If one shows an error, stop there; the later ones depend on it.

```
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

3. Open http://localhost:8000

While you change the design, run `npm run dev` in a second terminal. Run the tests with `php artisan test`.

On Mac or Linux, use `cp` instead of `copy`.

**Moving to Laravel 13:** Laravel 12 gets security fixes until February 2027. On a computer with PHP 8.3 or newer, run `composer update` and then `php artisan test`. The project already allows Laravel 13.

## Where to change things

| What | File |
| --- | --- |
| Phone, email, brokerage, social links | `config/agent.php` |
| Colours and fonts | top of `resources/css/app.css` |
| Home page text, including the bio | `resources/views/pages/home.blade.php` |
| Main banner | text and buttons: `resources/views/components/hero-banner.blade.php`; picture (without text): `public/images/brand/hero/top-header-clean.jpg` |
| Photos on the property type tiles | `public/images/types/` |
| Listings | `listings/` (one folder each) |
| Client reviews | `database/data/testimonials.php` |
| Property types | `app/Enums/PropertyType.php` |

## Add a listing

1. Run `php artisan listings:new "123 Main St Brampton"`. It makes `listings/123-main-st-brampton/listing.txt`.
2. Open `listing.txt` in Notepad and fill it in.
3. Put the photos in the same folder, named `01.jpg`, `02.jpg` and so on. The first one is the cover.
4. Run `php artisan listings:sync`.

If something is missing or misspelled, the command says which line to fix, and the other listings still load.

- **Change a listing:** edit its `listing.txt` and run `php artisan listings:sync` again.
- **Mark a listing as sold:** fill in `Sold on` and `List price`, change `Price` to the sold price, and sync.
- **Hide a listing:** write `Show on site: no` and sync. Deleting the folder does not remove it from the site.
- **No public price:** write `Price: contact`. The site shows "Contact for price".
- **Notice:** a short message in a box at the top of the page, such as `Notice: Sold conditional`.
- **Map:** `no`, or the two numbers you get by right-clicking the place in Google Maps.

The invented samples are removed by `php artisan migrate` and are no longer loaded anywhere.

## Put it on Hostinger

1. Set PHP to 8.3 or newer, turn on SSL, and create a MySQL database and a mailbox.
2. On your computer, run `npm run build` and `composer install --no-dev --optimize-autoloader`.
3. Upload the project, without `node_modules`, to a folder named `laravel` beside `public_html`.
4. Copy everything inside `public` into `public_html`, including `.htaccess`. Then replace `public_html/index.php` with `deploy/index.php`.
5. In phpMyAdmin, import your database export. `database/realestate.sql` has the tables and the sample listings.
6. Edit `laravel/.env`:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://www.jprandhawa.ca
LOG_LEVEL=error
DB_DATABASE=, DB_USERNAME=, DB_PASSWORD=        from Hostinger
MAIL_MAILER=smtp
MAIL_USERNAME=, MAIL_PASSWORD=                  the mailbox you made
MAIL_FROM_ADDRESS=                              the same mailbox
```

7. If you have SSH, run `php artisan optimize` in the `laravel` folder. Run it again after every `.env` or view change.
8. Send yourself a message through the contact form on the live site.

After that, a design change means running `npm run build` and uploading `public/build` again.
To add listings after launch, sync on your computer, export the database into Hostinger, and upload the new folder from `public/images/properties` to `public_html/images/properties`. Export the live `inquiries` table first, so you do not lose messages.

## Contact messages

Each message is saved in the `inquiries` table first, then emailed to `AGENT_EMAIL`. If `emailed_at` is empty, the email failed; check the mail settings and `storage/logs`. Visitors can send six messages an hour.
