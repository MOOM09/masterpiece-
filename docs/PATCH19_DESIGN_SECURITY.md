# Visit Jordan — Patch 19

Base: e32b215c52e1667758dbcab05f9a9864984dc4da.

## Design
- Shared public header: transparent above photo heroes, white after scrolling past the first hero, keyboard/pointer image previews in mega menus, responsive navigation and language control.
- Existing public photo heroes preserved; missing tourism/service headers gain photos from the existing SiteImage registry. Chat and operational dashboards remain functional workspaces rather than full-screen marketing heroes.
- Trending events use equal cards and a bounded, shadow-free carousel. Footer: resources/views/public/partials/footer.blade.php. Removed unverified social/placeholder destinations; restore real links when available.
- Local, OFL-licensed Noto Serif and Noto Sans Arabic fonts; independent Visit Jordan identity. Existing content translations are not comprehensively rewritten.
- Original animated CSS Petra mascot at bottom left; reduced-motion preferences respected.
- Shared chat UI for three roles, with distinct permissions and persistent, encrypted account conversation history. Guests keep history in their current session only. Prior single-session history is not imported. Maximum 40 conversations per account per scope, 100 turns per conversation; guests 8 conversations, 15 turns. Only the latest six turns are passed to the model.

## Security review of the supplied version
- Reviewed current tracked tree for environment files and obvious credential-bearing artifacts: templates only; this is not a secret scan of history or local configuration.
- Existing server-side Gemini key, fallback and quotas, Laravel CSRF, role/active/verification checks, hashing and resource scoping retained.
- Added account/scope filtering for every conversation operation, bounded history, encrypted database casts, safe text-node rendering of model content, URL allowlist for maps, named request limits, private/no-store responses, nosniff, referrer policy, framing protection and a strict CSP on the AI views. HSTS only on production HTTPS.
- No global restrictive CSP retrofit: legacy pages require separate inventory of scripts, third-party services and inline styles. Existing owner microsite headers are preserved.
- No new paid APIs or changes to booking/payment calculations.

## Before deployment
1. Run existing and new tests against the dedicated testing database, verify all three roles, try cross-account conversation IDs, and visually check all public pages in Arabic/English on desktop/mobile.
2. Run composer audit and npm audit. Review actionable dependency findings; don't force-upgrade indiscriminately.
3. Ensure the server document root is public/ only; protect .env, storage logs, backups, database dumps and .git. Ensure no secrets in Git history (a redacted secret scan is recommended). Rotate exposed/demo credentials; never paste keys or passwords into logs or chat.
4. Set APP_ENV=production, APP_DEBUG=false, LOG_LEVEL=warning and SESSION_SECURE_COOKIE=true for HTTPS deployment; verify APP_URL and reverse proxy HTTPS configuration. Consider SESSION_ENCRYPT=true before launch (existing sessions may be invalidated).
5. Verify real response headers, CORS allowlists, HTTPS, DB least privilege, backup/restore and production credentials on the actual deployment. These cannot be certified from source alone.

Reference: https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html

## Follow-up 19B
- Replaced the Treasury mascot with a red-and-white shemagh character at the physical right edge.
- Restored the centered coverflow, retaining text overlay contrast but removing the ground/card shadows. The trending range counter is no longer shown.
- The utility strip stays at the initial top of the page; the main nav follows scrolling. Dropdowns open on click, with preview changes on pointer/keyboard focus.
- The three assistants share the full website header and language picker, and no longer show the star decoration.
- Added Arabic/French dictionaries for the public brand, chat welcome and suggestions, About Jordan, geography, common travel information, governorate interface and many other public labels. Long historical text, legacy scripted widgets and database entries without a translation may still fall back to English; existing stored translations are not overwritten.
