# Read typed limits from Laravel configuration

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer.
2. Copy `ImportSettings.php` to `app/Services/ImportSettings.php`. Change its namespace to `App\Services` and import `App\Services\ImportSettings` wherever you use it.
3. Add `config/imports.php` with `return ['batch_size' => (int) env('IMPORT_BATCH_SIZE', 200)];`. Laravel aliases its config repository to the class used by ImportSettings.
4. Inject ImportSettings into the import command and pass `batchSize()` to your database chunking or file-processing loop. Refresh the production config cache with `php artisan config:cache`.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   $limit = app(ImportSettings::class)->batchSize();
   ~~~

6. Set `IMPORT_BATCH_SIZE=350`, clear cached config in development, and verify the command uses batches of 350. Copy `ImportSettingsTest.php` to `tests/Unit/ImportSettingsTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=ImportSettingsTest`.

[Laravel documentation](https://laravel.com/docs/13.x/configuration)
