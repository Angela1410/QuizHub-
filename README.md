# QuizHub — local classroom prototype
Requirements: PHP 8.2+, Composer, PHP extensions required by Laravel (including mbstring, XML, PDO SQLite), internet for dependency installation. Use a terminal in this folder.

```sh
composer install
cp .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate
php artisan serve
```
On Windows Command Prompt use `copy .env.example .env` instead of `cp`. Open http://127.0.0.1:8000. All three sample accounts use password `QuizHub123!`: admin@quizhub.test, instructor@quizhub.test, student@quizhub.test. Local demo only; change credentials before deployment.

Demo: sign in as instructor, create draft, add questions (one option per line; correct option is 1-based), publish. Sign out, sign in as student, start Computer Basics, choose answers, submit and view score. Sign in as instructor to see report; admin can create and deactivate accounts. To edit quiz settings use Manage quiz. Questions can be added in draft status; editing/deleting existing questions and advanced settings are not implemented. Results are scores, not detailed answer feedback. Repeat attempts are allowed. Dates use server timezone (UTC by default). Timer rejects late answers; no autosave. Do not use for high-stakes exams without further testing.

Git: local history is included as `quizhub.bundle` in the submission archive; clone with `git clone quizhub.bundle QuizHub-history`. Create your own remote repository and push after review; no remote link has been created.

Verification: PHP syntax checks passed for routes, bootstrap, public entry and migration. Composer and required PHP extensions unavailable in authoring environment; migration, browser tests and Laravel integration are pending. See docs/Testing.md.
