# FilamentCraft site starter

A Laravel app with a finished company website that you edit in the browser.

![The Northbay Joinery homepage](.github/images/website.jpg)

The website belongs to Northbay Joinery, a workshop in Leith that does not exist. It gives you
something real to take apart: five pages, a header and footer, a survey request form that
lands in an inbox, four finished looks to switch between, and 21 photographs already in the
media library. Change the words and pictures and it is your site.

Built on Laravel 13, Filament 5 and [FilamentCraft](https://filamentcraft.dev).

## Before you start

- PHP 8.3 or newer and Composer 2. No Node, no build step.
- A FilamentCraft license. The package is installed from a private Composer registry, and
  setup asks for the email you bought it with and your license key.
  [Get a license](https://filamentcraft.dev/pricing).

## Install

```bash
git clone https://github.com/filamentcraft/starter-site my-site
cd my-site
composer setup
```

`composer setup` checks your license against `packages.filamentcraft.dev`, installs the
dependencies, creates a SQLite database, builds the website and prints where to sign in. It is
safe to run again.

Then start the server:

```bash
composer dev
```

Open http://localhost:8000 for the website and http://localhost:8000/admin for the panel.
Sign in as `admin@example.com` with the password `password`, and change both.

With [Laravel Herd](https://herd.laravel.com), skip `composer dev`: run `herd link` in the
project and set `APP_URL=http://my-site.test` in `.env`.

<details>
<summary>Installing without a prompt (CI, Docker, servers)</summary>

Setup reads the credentials from any of these, in order, and never asks:

1. `COMPOSER_AUTH` with an `http-basic` entry for `packages.filamentcraft.dev`
2. an `auth.json` next to `composer.json`
3. your global Composer credentials
   (`composer config --global http-basic.packages.filamentcraft.dev you@example.com KEY`)
4. `FILAMENTCRAFT_EMAIL` and `FILAMENTCRAFT_KEY`

</details>

## Editing the website

![The visual editor open on the homepage](.github/images/editor.jpg)

In the panel, **Website builder** opens the editor on the homepage. Click a section to change
it, or click a heading on the page and type. Drag to reorder, **Add section** for something
new. **Save** keeps a draft, **Publish** puts it live, and the clock icon lists every saved
version of the page. The dashboard counts new messages and unpublished changes and lists every
page with a shortcut into the editor.

The contact page is a Form section: name, email, phone, postcode, what we are making, a rough
budget, the idea and up to 10 MB of photos. Add, remove or reorder fields in the editor.
Requests arrive under **Inbox**, with the photos ready to download. To also get them by email,
set `FILAMENTCRAFT_FORMS_NOTIFY=you@example.com` and configure `MAIL_*` in `.env`.

### Four looks

![The Themes panel with the four Northbay looks](.github/images/themes.jpg)

The paint-roller icon in the editor opens **Themes**, with four looks made for this site:

| Look | Feel |
|---|---|
| Northbay | The house look: Schibsted Grotesk, chalk-blue accents, dark workshop hero |
| Workshop | Warm oak and rust, Fraunces and Work Sans, rounded corners |
| Architectural | Monochrome, square edges, Inter Tight, large photographs, uppercase buttons |
| Heritage | Parchment and racing green, Newsreader and Public Sans |

**Preview** shows a look on your own pages before anything changes. **Style only** swaps the
colours, fonts and corners and keeps your content. **Full theme** also rebuilds the five pages,
header and footer in that look from the original Northbay copy. Either way **Restore previous
design** (or **Undo** on the notice) puts things back.

## Where things live

| Path | What it is |
|---|---|
| `app/Blueprints/NorthbaySite.php` | The site: pages, header, footer and SEO defaults |
| `app/Blueprints/Pages/` | One class per page, listing its sections and their content |
| `app/Themes/NorthbayLook.php` | The four looks: color schemes, fonts, corners and home page layout |
| `app/Themes/NorthbayPreset.php` | Turns each look into a theme preset in the editor's Themes panel |
| `public/images/themes/` | The preview card of each look |
| `app/Support/SiteImages.php` | The seeded photographs and their alt text |
| `resources/images/` | The photographs themselves |
| `app/Filament/Widgets/` | The dashboard: message and page counts, and the page list |
| `config/filamentcraft.php` | Package settings. `public_routes` is on, so FilamentCraft serves `/` |
| `bin/license` | The license check that runs before `composer install` |

The blueprint classes only matter the first time the database is seeded. After that the
website lives in the database and is edited in the panel.

## Making it yours

You can do everything in the editor. If you would rather start from your own content in code,
edit the blueprint classes and rebuild:

```bash
php artisan migrate:fresh --seed
```

That wipes the database, including anything changed in the editor.

A few things worth changing first:

- **Name and colors.** `NorthbayLook` holds each look's three color schemes (page, accent
  band, dark hero and footer) and its fonts; the site is seeded with `Northbay`. In the editor
  they are under the gear icon, or pick another look under Themes.
- **Looks.** Add a case to `NorthbayLook` for a new look; `NorthbayPreset` registers every
  case. `php artisan filamentcraft:presets --strict` checks them. To refresh a card image,
  capture the homepage of the look at 1440 px wide and save it, 800 px wide, as
  `public/images/themes/{look}/home.webp`.
- **Photographs.** Drop files into `resources/images`, add them to `SiteImages::ALT`, and use
  them with `$this->image('file-name')`.
- **Pages.** Add a class to `app/Blueprints/Pages` and list it in `NorthbaySite::pages()`.
  Any of FilamentCraft's 40 sections can go in it.

## Going live

- Set `APP_URL` to the real domain. Links, the sitemap and social cards are built from it.
- Give the server your registry credentials through `COMPOSER_AUTH`, or on Laravel Forge under
  **Site → Settings → Composer**.
- Add `php artisan filamentcraft:upgrade` to your deploy script after `migrate`. Composer
  updates do not publish new FilamentCraft migrations or assets on their own.
- With Redis available, set `FILAMENTCRAFT_CACHE_ENABLED=true` and
  `FILAMENTCRAFT_CACHE_STORE=redis` to cache rendered sections.
- To make no requests to fonts.bunny.net, set `FILAMENTCRAFT_FONTS_SELF_HOST=true` and add
  `php artisan filamentcraft:fonts` to your deploy script.
- `php artisan filamentcraft:doctor` checks the install and tells you how to fix what it finds.

## Tests

```bash
composer test
```

Runs Pint, PHPStan at level 6 and the Pest suite. The GitHub workflow does the same; add
`FILAMENTCRAFT_EMAIL` and `FILAMENTCRAFT_KEY` as repository secrets so it can install the
package.

## The other starter kits

- [starter-store](https://github.com/filamentcraft/starter-store): one shop, with a catalog,
  cart, checkout and orders.
- [starter-multistore](https://github.com/filamentcraft/starter-multistore): a platform where
  every merchant gets their own store.

## License

The code in this repository is MIT licensed. FilamentCraft itself is commercial software.
Photographs are from Unsplash; see [CREDITS.md](CREDITS.md).
