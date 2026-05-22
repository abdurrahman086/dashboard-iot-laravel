# AGENTS.md — HydroponicsDashboard

## Project Purpose
IoT Web Dashboard: Laravel + Node-RED + MQTT. Full specs in `.agents/` (PRD, design, task instructions).

## Current State
- **Database:** MySQL (`iot_dashboard`) via `127.0.0.1:3306`, user `root`, pw `bdurajaa`
- **Auth:** Laravel Breeze (Blade + Alpine.js) installed — routes include login, register, password reset, email verification, profile management
- **Seed users:** `admin@example.com` / `password` (role: admin), `user@example.com` / `password` (role: user)
- **User roles:** `enum('admin', 'user')` with default `'user'` on `users` table
- **Middleware:** `AdminMiddleware` registered as `'admin'` alias — checks `auth()->user()->role === 'admin'`
- **Models:** `User`, `Category`, `Device`, `DeviceLog` — use PHP 8 attributes (`#[Fillable]`, `#[Hidden]`)
- **Controllers:** `CategoryController`, `DeviceController` (full resource CRUD), `DashboardController`
- **Views:** Blade index/create/edit/show for both Categories & Devices; dynamic form (Alpine.js `x-show` hides/shows unit field based on sensor/actuator type selection)
- **Dashboard:** Redesigned with summary stat cards (total/sensors/actuators/active), device cards with latest values, category badges, and ApexCharts sensor history line chart
- **Frontend:** Tailwind CSS v3 (PostCSS), Vite, Figtree font, ApexCharts for data visualization
- **Node-RED:** Installed v4.1.10, flow configured at `storage/node-red/flows.json` — MQTT In → JSON parse → Function (INSERT query) → MySQL
- **Simulator:** Node.js script at `storage/node-red/simulate-sensor.js` to publish test telemetry data

## Commands
| Command | Action |
|---|---|
| `composer run setup` | Install deps, copy `.env`, generate key, migrate, build assets |
| `composer run dev` | Run `php artisan serve` + `queue:listen` + `pail` + `vite` concurrently |
| `composer run test` | `php artisan config:clear` then `php artisan test` |
| `npm run dev` | Vite dev server only |
| `php artisan migrate` | Run pending migrations to MySQL |
| `node storage/node-red/start-nodered.sh` | Start Node-RED with project config |
| `node storage/node-red/simulate-sensor.js` | Simulate MQTT sensor telemetry data |
| `php artisan db:seed` | Seed admin + regular user accounts |

## Env & Config Notes
- `.env` has `DB_CONNECTION=mysql` pointing to local MySQL
- Session, cache, queue all use `database` driver
- Tests use SQLite `:memory:` per `phpunit.xml`
- MariaDB must be running for local dev (system service with user `root`, pw `bdurajaa`)
- Node-RED flow auto-loads from `storage/node-red/flows.json`
- MQTT broker required (default: `broker.hivemq.com:1883`); simulator uses `mqtt` npm package
- Node-RED credentials stored in `storage/node-red/flows_cred.json` (unencrypted)

## Next Steps (from `.agents/task-instruction.md`)
1. ~~Create `AdminMiddleware` to guard admin-only routes~~ ✅
2. ~~Build models/migrations: `Category`, `Device`, `DeviceLog`~~ ✅
3. ~~Create controllers: `CategoryController`, `DeviceController`~~ ✅
4. ~~Build Blade views: dynamic form (show/hide unit field based on sensor/actuator)~~ ✅
5. ~~Build dashboard cards with ApexCharts on home page~~ ✅
6. ~~Set up Node-RED flow: MQTT → JSON parse → MySQL insert~~ ✅
7. ~~End-to-end testing: simulate sensor data → verify in DB → verify in dashboard~~ ✅

## Framework Quirks (Laravel 13)
- PHP 8 attributes on models instead of `$fillable`/`$hidden` properties
- Tailwind v3 via PostCSS (Breeze changed from v4 during install)
- Vite config at `vite.config.js` with `laravel-vite-plugin`
