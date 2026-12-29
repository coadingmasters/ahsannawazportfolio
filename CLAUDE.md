# Ahsan Nawaz portfolio - rules for working on this project

Explain things to the owner in short, simple words.

The Laravel app is in the folder `ahsannawaz/`. Live site: https://ahsansystems.com

## Start it on this PC

This app needs PHP 8.4. The normal `php` on this PC is 8.3 and belongs to another project, so do not change it. Always use the full path (PowerShell, inside `ahsannawaz/`):

- Server: `& "$env:LOCALAPPDATA\php84\php.exe" artisan serve --port=8030`, then open http://127.0.0.1:8030
- Tests: `& "$env:LOCALAPPDATA\php84\php.exe" artisan test`
- Composer: `& "$env:LOCALAPPDATA\php84\php.exe" "$env:LOCALAPPDATA\ComposerBin\composer.phar" install`
- CSS and JS: `npm run build`, then `node build-assets.mjs`

Ports 8000, 8020 and 8811 belong to other projects. The local database is the file `database/database.sqlite`, with sample content from the seeders. The live site has its own database.

## For each change

1. `git pull`
2. Make the change.
3. Run the build and the tests, and look at the page at http://127.0.0.1:8030.
4. Commit and push to `main`.
5. Check with `gh run watch` that the deploy succeeded, then tell the owner.

## Always

- A push to `main` goes live at once. There is no test site.
- **This repository is public.** Never commit passwords, keys, `.env` or data of visitors, and never ask for a password in chat.
- Ask before anything that could delete or change live data. Never run `deploy.sh --fresh`, `migrate:fresh` or the seeders on the live site.
- The same hosting account runs other live sites with real customers. Never touch anything outside the folder of this site.
- The folder `zayatrip` in the live folder of this site belongs to zayatrip.ahsansystems.com, which has its own repository. The deploy leaves it alone (`--exclude='/zayatrip'`), never take that out.
- To stop all deploys: `gh variable set DEPLOY_ENABLED --body false`. With `true` they run again.
- Every deploy first saves the live database in `storage/app/private/backups` on the server (the last 10).
- Do not change files directly on the server. The next deploy would overwrite them.
- Use the push to GitHub, not the old `deploy.sh`.
- The CV and the pictures from the admin area are in `public/storage` on the server. A deploy never touches them.
- Never say something works if you did not check it.

## Code

- Styles are in `public/css`. `build-assets.mjs` writes the small copies to `public/dist/css`, never edit those by hand.
- `critical-*.css` holds the styles of the first screen, made by `snapshot.sh`. It is not made again by a deploy. After a big change at the top of a page, check that page live.
- `.htaccess` in the app folder keeps private files closed and sets PHP 8.4. Do not remove it.
