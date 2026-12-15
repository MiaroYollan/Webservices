# AGENTS — PHP views

Read root [AGENTS.md](../../AGENTS.md) first. Security: [../../SECURITY.md](../../SECURITY.md).

## Purpose

HTML (and fragments) live as PHP files under `app/views/`. Controllers call `$app->render('name', $data)`; the render map resolves names inside this directory and appends `.php`.

## Conventions

1. Full pages capture their page content and include `layout.php`; nested pages can use `dirname(__DIR__) . '/layout.php'`.
2. The renderer provides `$e`, an HTML escaping helper. Escape all dynamic text and attribute values with `$e($value)`.
3. `$base_url`, `$app_env`, and `$csp_nonce` are provided to every view. Use `$base_url` for links and the nonce on inline scripts or styles.
4. Do not read environment variables, superglobals, databases, or Flight facades in templates. Controllers pass all page data.
5. Keep business logic out of views. PHP control flow should only display already prepared data.
6. JSON APIs return `$app->json(...)`; they do not use views.
