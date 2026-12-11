<?php

declare(strict_types=1);

/**
 * Static site generator for deploying EDUCTIVE (CodeIgniter 4 without DB) to Vercel.
 *
 * Renders every GET route defined in app/Config/Routes.php in production mode
 * (so the CI4 Debug Toolbar is omitted), converts generated URLs to clean
 * root-relative paths, and copies public/ static assets into dist/.
 */

use CodeIgniter\Boot;
use CodeIgniter\Config\Factories;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\SiteURI;
use CodeIgniter\HTTP\UserAgent;
use Config\App;
use Config\Paths;
use Config\Services;

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "This script must be run from the command line.\n");
    exit(1);
}

$rootDir   = realpath(__DIR__ . '/..');
$publicDir = $rootDir . DIRECTORY_SEPARATOR . 'public';
$distDir   = $rootDir . DIRECTORY_SEPARATOR . 'dist';

if ($rootDir === false || ! is_dir($publicDir)) {
    fwrite(STDERR, "Could not locate project root or public/ directory.\n");
    exit(1);
}

// Force production environment so DebugToolbar and dev error overlays are disabled.
if (! defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'production');
}
$_ENV['CI_ENVIRONMENT']    = 'production';
$_SERVER['CI_ENVIRONMENT'] = 'production';

if (! defined('FCPATH')) {
    define('FCPATH', $publicDir . DIRECTORY_SEPARATOR);
}

require $rootDir . '/app/Config/Paths.php';
$paths = new Paths();

require $paths->systemDirectory . '/Boot.php';

/**
 * Bootstraps CodeIgniter internals cleanly for static rendering in CLI.
 */
final class StaticExporter extends Boot
{
    public static function prepare(Paths $paths): void
    {
        static::definePathConstants($paths);
        if (! defined('APP_NAMESPACE')) {
            static::loadConstants();
        }
        static::checkMissingExtensions();
        static::loadEnvironmentBootstrap($paths);
        static::loadCommonFunctions();
        static::loadAutoloader();
        static::autoloadHelpers();
    }
}

StaticExporter::prepare($paths);

const DUMMY_ORIGIN = 'https://eductive.local';

// Configure App with a predictable origin and empty indexPage for clean URLs.
$appConfig            = new App();
$appConfig->baseURL   = DUMMY_ORIGIN . '/';
$appConfig->indexPage = '';
Factories::injectMock('config', 'App', $appConfig);

/**
 * Renders a single CodeIgniter route URI via the front-controller pipeline.
 */
function renderRoute(App $appConfig, string $routePath): string
{
    $normalized = '/' . ltrim($routePath, '/');

    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI']    = $normalized;
    $_SERVER['SCRIPT_NAME']    = '/index.php';
    $_SERVER['HTTP_HOST']      = 'eductive.local';
    $_SERVER['HTTPS']          = 'on';

    Services::reset(true);
    Factories::injectMock('config', 'App', $appConfig);

    $uri     = new SiteURI($appConfig, $normalized);
    $request = new IncomingRequest(
        $appConfig,
        $uri,
        'php://input',
        new UserAgent()
    );
    Services::injectMock('request', $request);

    $app = Services::codeigniter($appConfig);
    $app->initialize();
    $app->setContext('web');
    $app->setRequest($request);

    $response = $app->run(null, true);
    $status   = $response->getStatusCode();

    if ($status !== 200) {
        throw new RuntimeException("Route '{$normalized}' returned HTTP {$status}.");
    }

    $html = (string) $response->getBody();
    // Convert dummy origin URLs into portable root-relative paths.
    $html = str_replace(DUMMY_ORIGIN . '/', '/', $html);
    $html = str_replace(DUMMY_ORIGIN, '/', $html);

    return $html;
}

/**
 * Recursively deletes a directory if it exists.
 */
function removeDirectory(string $dir): void
{
    if (! is_dir($dir)) {
        return;
    }

    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );

    foreach ($items as $item) {
        if ($item->isDir()) {
            rmdir($item->getPathname());
        } else {
            unlink($item->getPathname());
        }
    }

    rmdir($dir);
}

/**
 * Recursively copies files from source to destination, skipping PHP and Apache files.
 */
function copyStaticAssets(string $src, string $dst): void
{
    if (! is_dir($dst)) {
        mkdir($dst, 0775, true);
    }

    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    $skipNames = ['index.php', '.htaccess'];

    foreach ($items as $item) {
        $relPath    = substr($item->getPathname(), strlen($src) + 1);
        $targetPath = $dst . DIRECTORY_SEPARATOR . $relPath;

        if ($item->isDir()) {
            if (! is_dir($targetPath)) {
                mkdir($targetPath, 0775, true);
            }
            continue;
        }

        if (in_array($item->getFilename(), $skipNames, true) || $item->getExtension() === 'php') {
            continue;
        }

        copy($item->getPathname(), $targetPath);
    }
}

$routesToExport = [
    '/'               => 'index.html',
    '/dashboard'      => 'dashboard.html',
    '/karakter'       => 'karakter.html',
    '/avatar'         => 'avatar.html',
    '/room'           => 'room.html',
    '/games/coloring' => 'games/coloring.html',
    '/games/puzzle'   => 'games/puzzle.html',
    '/games/quiz'     => 'games/quiz.html',
    '/games/waste'    => 'games/waste.html',
];

removeDirectory($distDir);
mkdir($distDir, 0775, true);

copyStaticAssets($publicDir, $distDir);

foreach ($routesToExport as $route => $outputRelPath) {
    $html       = renderRoute($appConfig, $route);
    $outputFile = $distDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $outputRelPath);
    $outputParent = dirname($outputFile);

    if (! is_dir($outputParent)) {
        mkdir($outputParent, 0775, true);
    }

    file_put_contents($outputFile, $html);
    echo "Generated: {$route} -> dist/{$outputRelPath}\n";
}

echo "\nStatic build complete in dist/.\n";
