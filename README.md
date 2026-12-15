# Pokédex System

Simple CRUD system para sa Pokémon. Gawa gamit ang **PHP + MySQL + Bootstrap 5**.

## Features
- Public Pokédex: search, filter by type, responsive cards
- Admin login (hashed password, CSRF protection)
- Create / Read / Update / Delete Pokémon
- Image upload (JPG, PNG, WEBP, GIF · max 2 MB) o Image URL
- Change password page
- Import 1000+ Pokémon galing sa PokeAPI + Download SQL (backup / pang-share)
- Pagination at search sa public page at admin page

## Paano i-run (XAMPP)
1. I-copy ang folder sa `C:\xampp\htdocs\pokemon-system`
2. I-start ang **Apache** at **MySQL** sa XAMPP Control Panel
3. Sa `http://localhost/phpmyadmin`, i-import ang `database.sql`
4. Buksan ang `http://localhost/pokemon-system/`
5. Admin login: `admin` / `admin123` → palitan agad sa **Change password**

Kung iba ang DB user/password mo, baguhin sa `config.php`.

## Paano mag-load ng 1000+ Pokémon
1. Mag-login bilang admin → **Admin** page → i-click ang **Import 1000+**.
2. I-click ang **Start import** (kailangan ng internet, 1–3 minuto). Kinukuha nito ang totoong name, primary type, HP/Attack/Defense, at official artwork ng lahat ng Pokémon sa PokeAPI.
3. Pagkatapos, i-click ang **Download SQL** para makuha ang `pokemon_full.sql`. Ito na ang bagong SQL file na pwede mong i-commit sa GitHub; ang mga kagrupo ay i-import lang ito sa phpMyAdmin, hindi na kailangang mag-import ulit sa PokeAPI.

> Ang dual-type na Pokémon ay primary type lang ang naka-save sa `type`. Nasa description ang buong types (hal. "Fire / Flying").

## Structure
| File | Gamit |
|---|---|
| `index.php` | Public list, search, filter |
| `login.php`, `logout.php` | Admin session |
| `admin.php` | Table ng lahat ng Pokémon (admin only) |
| `form.php` | Add / Edit + upload (admin only) |
| `delete.php`, `delete_modal.php` | Delete + confirmation |
| `change_password.php` | Palitan ang password |
| `import_pokemon.php`, `import_save.php` | Import ng buong Pokédex (admin only) |
| `export_sql.php` | I-download ang `pokemon_full.sql` (admin only) |
| `config.php` | DB connection, helpers, auth, upload |
| `style.css` | Colors at design system |

## Paano i-upload sa GitHub
1. Gumawa ng account sa github.com, tapos **New repository** (pangalan: `pokemon-system`). Huwag mag-check ng "Add a README".
2. Sa loob ng project folder, buksan ang **Git Bash** (o terminal) at i-run:
   ```bash
   git init
   git add .
   git commit -m "Initial commit: Pokedex system"
   git branch -M main
   git remote add origin https://github.com/<username>/pokemon-system.git
   git push -u origin main
   ```
3. Para sa mga kagrupo: `git clone https://github.com/<username>/pokemon-system.git` sa loob ng `htdocs`, tapos ulitin ang steps 2–4 sa taas.
4. Pagkatapos mag-edit: `git add .` → `git commit -m "message"` → `git push`.

Walang command line? Gamitin ang **GitHub Desktop**, o sa repo page i-click ang **Add file → Upload files** at i-drag ang lahat ng files (kasama ang `uploads/.htaccess`).

> Hindi nagre-run ng PHP ang GitHub Pages. Code storage at collaboration lang ang GitHub. Para ma-open online, mag-upload sa PHP hosting (hal. InfinityFree), i-import ang `database.sql`, at i-update ang DB details sa `config.php`.
