<?php
namespace Deployer;

require 'recipe/common.php';

/**
 * Загрузка конфигурации из .env файла
 */
function loadDeployConfig($file = '.deploy.prod')
{
    if (!file_exists($file)) {
        throw new \Exception("Deploy config file {$file} not found");
    }

    $config = [];
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }

        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $config[trim($key)] = trim($value);
        }
    }

    return $config;
}

// Загружаем конфигурацию
try {
    $config = loadDeployConfig();
} catch (\Exception $e) {
    writeln('<error>' . $e->getMessage() . '</error>');
    exit(1);
}

set('application', $config['APP_NAME'] ?? 'PHP Application');
set('keep_releases', intval($config['KEEP_RELEASES'] ?? 5));


host('production')
    ->setHostname($config['DEPLOY_HOST'])
    ->set('deploy_path', $config['DEPLOY_PATH'])
    ->set('user', $config['DEPLOY_USER'] ?? 'deployer')
    ->setForwardAgent(true);


// Shared файлы и директории (для PHP приложения)
add('shared_files', [
    'config/database.php',
    'config/app.php',
    '.env',
]);

add('shared_dirs', [
    'logs',
    'uploads',
    'tmp',
    'storage',
]);

add('writable_dirs', [
    'logs',
    'uploads',
    'tmp',
    'storage',
]);

// Кастомные задачи
task('deploy:config', function () use ($config) {
    // Копируем или создаем конфигурационные файлы
    $sharedPath = "{{deploy_path}}/shared";

    // Пример: создаем .env файл если его нет
    if (!test("[ -f {$sharedPath}/.env ]")) {
        run("cp {{release_path}}/.env.example {$sharedPath}/.env");
        writeln('<info>Created .env file from example</info>');
    }
})->desc('Setup configuration files');

task('deploy:build', function () {
    // Если используете сборку фронтенда
    if (test("[ -f {{release_path}}/package.json ]")) {
        run('cd {{release_path}} && npm install --silent');
        run('cd {{release_path}} && npm run build');
        writeln('<info>Frontend built successfully</info>');
    }
})->desc('Build frontend assets');

task('deploy:database', function () use ($config) {
    // Миграции базы данных, если есть
    if (test("[ -f {{release_path}}/migrations/init.php ]")) {
        run('cd {{release_path}} && php migrations/init.php');
        writeln('<info>Database migrations completed</info>');
    }

    // Или если используете Phinx или другую систему миграций
    if (test("[ -f {{release_path}}/vendor/bin/phinx ]")) {
        run('cd {{release_path}} && php vendor/bin/phinx migrate');
    }
})->desc('Run database migrations');

task('deploy:cache', function () {
    // Очистка кеша, если приложение использует кеширование
    if (test("[ -f {{release_path}}/bin/clear-cache.php ]")) {
        run('cd {{release_path}} && php bin/clear-cache.php');
    }

    // Оптимизация автозагрузки Composer
    run('cd {{release_path}} && composer dump-autoload --optimize');
})->desc('Clear cache and optimize');

task('deploy:permissions', function () {
    // Настройка прав доступа
    run('chmod -R 755 {{release_path}}/public');
    run('chmod -R 775 {{release_path}}/logs');
    run('chmod -R 775 {{release_path}}/uploads');
    run('chmod -R 775 {{release_path}}/tmp');
})->desc('Set proper permissions');

// Основной процесс деплоя
task('deploy', [
    'deploy:prepare',
    'deploy:vendors',
    'deploy:config',
    'deploy:build',
    'deploy:database',
    'deploy:cache',
    'deploy:permissions',
    'deploy:publish',
]);

// Хуки
after('deploy:failed', 'deploy:unlock');
after('deploy:publish', 'success');

// Задача для отображения информации о деплое
task('deploy:info', function () use ($config) {
    writeln('🚀 <info>Deploying ' . $config['APP_NAME'] . '</info>');
    writeln('📦 <info>Repository:</info> ' . $config['REPOSITORY']);
    writeln('🎯 <info>Target:</info> ' . $config['DEPLOY_HOST']);
    writeln('📁 <info>Path:</info> ' . $config['DEPLOY_PATH']);
})->desc('Display deploy information');

before('deploy', 'deploy:info');

// Задача для проверки конфигурации
task('config:check', function () use ($config) {
    $required = ['DEPLOY_HOST', 'DEPLOY_PATH', 'REPOSITORY'];

    writeln('🔍 <info>Checking deploy configuration...</info>');

    foreach ($required as $key) {
        if (empty($config[$key])) {
            writeln('<error>❌ Missing required parameter: ' . $key . '</error>');
        } else {
            writeln('<info>✅ ' . $key . ': ' . $config[$key] . '</info>');
        }
    }

    // Проверка существования SSH ключа
    $identityFile = $config['DEPLOY_IDENTITY_FILE'] ?? '~/.ssh/id_rsa';
    if (testLocally("[ -f {$identityFile} ]")) {
        writeln('<info>✅ SSH key found: ' . $identityFile . '</info>');
    } else {
        writeln('<error>❌ SSH key not found: ' . $identityFile . '</error>');
    }
})->desc('Check deploy configuration');