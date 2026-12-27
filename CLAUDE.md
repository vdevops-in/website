# vdevops.in — website repo

Code for the public site **vdevops.in**. Owner: Rakesh Verma (DevOps lead, 15+ years; AWS Solutions Architect; CKA). Background and goals: `docs/vdevops-knowledge.md`.

## Pipeline
- **Source of truth:** GitHub `vdevops-in/website`, branch `main`.
- **Change flow:** edit locally → test → commit → push. Small copy fixes go straight to `main`. Anything larger goes on a branch with a PR.
- **Hosting:** Hostinger Business Web Hosting (paid to April 2028), plain website `vdevops.in`. The repo is cloned into `public_html` over public HTTPS. Since 28 Nov 2026 the old Next.js site (`rakesh8081/vdevops-web`) is retired.
- **Deploying:** after a push to `main`, pull it onto the site with the Hostinger connector (`hosting_git_deploy-website-repository`, repo `https://github.com/vdevops-in/website.git`, branch `main`). Automatic deploy on push needs Hostinger's GitHub app to have access to the `vdevops-in` organisation; once it does, `hosting_deploy` with `type: static` sets it up.
- **Domain:** `vdevops.in`, registered and hosted at Hostinger.
- **The repo is public** (Hostinger clones it without credentials). Keep anything private, including client or employer names, out of it.
- **Do not** change DNS, billing or GitHub settings. Hostinger site changes go through the connector, with Rakesh's approval for anything destructive.

## Stack
- Plain HTML + one CSS file. No build step, no npm, no frameworks, no external scripts or fonts.
- `account/`: small PHP area for "Sign in with Anubandhan" (anubandhan.com is the identity provider; all mentoring lives there). Secrets live in `vdevops-config.php` outside `public_html`, never in this repo.
- `.htaccess`: HTTPS, 404 page, clean URLs (`/mentoring` serves `mentoring.html`), security headers, and blocks `.git`, `docs/`, `.md` and `.json` from being served.

## Files
- `index.html`: single landing page with hero, three pillars, mentoring, AWS audit packages, companies, resources and contact. Contact email: hello@vdevops.in.
- `styles.css`: all styling; light and dark via `prefers-color-scheme`; mobile breakpoint 760px.
- `404.html`, `favicon.svg`, `README.md`.
- Placeholders still to fill carry a `data-todo="…"` attribute: `grep -n data-todo *.html`.

## Rules
- Keep it fast and simple. No dependencies unless Rakesh asks. If a blog is needed, propose Astro first and wait for approval.
- Check at 375px and 1280px wide, light and dark, before committing.
- Never commit secrets, keys, tokens or personal data.
- Never mention Rakesh's personal website or use its email anywhere in this repo or on the site.
- Every page's footer credits the builder: "Website by 6digital.in" linking to https://6digital.in.
- Small commits with clear messages.
- Be crisp. Ask before large rewrites, and ask instead of assuming architecture or deploy decisions.
- Push only when Rakesh says so.
