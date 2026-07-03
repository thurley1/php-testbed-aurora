# php-testbed

A small PHP fixture for the StormBoard PHP structural parser (Spec 184). **Not** part of
`server/StormBoard.slnx` — it is a parsed fixture, exercised end-to-end by
`PhpTestbedIntegrationTests` (mirrors `lua-testbed/` / `testedness-testbed/`).

Two modules, deliberately different shapes:

- **`app/`** — a composer/PSR-4 module (`laravel/framework` + `phpunit/phpunit`). Namespaced
  classes/interface/trait/enum (`App\…`), a branchy `OrderService::transition`, `use`/`new`/`require`
  import edges, a namespace-less `helpers.php` (procedural → synthetic module type), a heredoc whose
  keywords must not inflate complexity, and a PHPUnit test (`OrderServiceTest extends TestCase`).
- **`wp-plugin/aurora-events/`** — a classic **WordPress plugin**: a `Plugin Name:` header, procedural
  top-level functions, `add_action`/`add_filter` hook registrations, a mixed PHP/HTML template helper,
  and a template-only file (no function/class → contributes no structural types).

The public mirror is `github.com/thurley1/php-testbed-aurora`, used by the live verify spec
`e2e/tests/manual/php-verify.spec.ts` (zip + git modes).
