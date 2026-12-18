<?php

/**
 * Install check: boots the Exponential Platform kernel and either creates and
 * publishes a folder or reads one back, both by remote id, through the public
 * repository API. Proves that the installed database takes new content, not
 * only that pages render.
 *
 *   php tests/Install/content.php write <remote_id> <name>
 *   php tests/Install/content.php read  <remote_id> <expected name>
 *
 * Parent location: INSTALL_CHECK_PARENT (default 2). Prints PASS or FAIL and
 * exits 0 or 1. Runs on PHP 7.4 and later.
 */

declare(strict_types=1);

use App\Kernel;
use eZ\Publish\API\Repository\Repository;
use Symfony\Component\Dotenv\Dotenv;

$root = dirname(__DIR__, 2);
require $root . '/vendor/autoload.php';
(new Dotenv())->bootEnv($root . '/.env');

$self = $argv[0];
$mode = $argv[1] ?? null;
$remoteId = $argv[2] ?? null;
$name = $argv[3] ?? null;
if (!in_array($mode, ['write', 'read'], true) || !$remoteId || !$name) {
    fwrite(STDERR, "usage: $self write|read <remote_id> <name>\n");
    exit(2);
}
$parent = (int) (getenv('INSTALL_CHECK_PARENT') ?: 2);

$kernel = new Kernel((string) $_SERVER['APP_ENV'], false);
$kernel->boot();
/** @var Repository $repository */
$repository = $kernel->getContainer()->get('ezpublish.api.repository');

try {
    $result = $repository->sudo(static function (Repository $repository) use ($mode, $remoteId, $name, $parent): string {
        $contentService = $repository->getContentService();
        if ($mode === 'write') {
            $struct = $contentService->newContentCreateStruct(
                $repository->getContentTypeService()->loadContentTypeByIdentifier('folder'),
                'eng-GB'
            );
            $struct->remoteId = $remoteId;
            $struct->setField('name', $name);
            $draft = $contentService->createContent(
                $struct,
                [$repository->getLocationService()->newLocationCreateStruct($parent)]
            );
            $content = $contentService->publishVersion($draft->getVersionInfo());

            return 'written content ' . $content->id;
        }

        $content = $contentService->loadContentByRemoteId($remoteId);
        $value = (string) $content->getFieldValue('name');
        if ($value !== $name) {
            throw new RuntimeException("content $remoteId has \"$value\", expected \"$name\"");
        }

        return 'read content ' . $content->id . ' "' . $value . '"';
    });
} catch (Throwable $e) {
    echo 'FAIL ', $mode, ': ', get_class($e), ': ', $e->getMessage(), "\n";
    exit(1);
}

echo 'PASS ', $mode, ': ', $result, "\n";
exit(0);
