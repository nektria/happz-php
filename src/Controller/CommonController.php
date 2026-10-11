<?php

declare(strict_types=1);

namespace Xgc\Controller;

use Symfony\Component\DependencyInjection\ContainerInterface;
use Throwable;
use Xgc\Dto\ArrayDocument;
use Xgc\Dto\Clock;
use Xgc\Dto\ContextInterface;
use Xgc\Infrastructure\ArrayDocumentReadModel;
use Xgc\Symfony\Controller\Controller;
use Xgc\Symfony\Controller\DocumentResponse;
use Xgc\Symfony\Controller\Route;
use Xgc\Utils\FileUtil;
use Xgc\Utils\JsonUtil;

use const PHP_VERSION;

readonly class CommonController extends Controller
{
    #[Route('/ping', method: 'GET')]
    public function ping(): DocumentResponse
    {
        return $this->documentResponse(new ArrayDocument(['response' => 'pong']));
    }

    #[Route('/version', method: 'GET')]
    public function version(ContainerInterface $container, ContextInterface $context): DocumentResponse
    {
        $migrationVersion = null;

        try {
            if ($container->has(ArrayDocumentReadModel::class)) {
                /** @var ArrayDocumentReadModel $readModel */
                $readModel = $container->get(ArrayDocumentReadModel::class);
                $versions = $readModel->readCustom(
                    table: 'doctrine_migration_versions',
                    order: 'version',
                    page: 1,
                    limit: 100,
                    filters: [],
                );
                /** @var array{version: string} $migration */
                $migration = $versions->first()->data ?? ['version' => 'DoctrineMigrations\\none'];

                $migrationVersion = explode('\\', $migration['version'])[1];
            }
        } catch (Throwable) {
        }

        try {
            $versionFile = JsonUtil::decode(FileUtil::read('/workspace/NK_VERSION'));
        } catch (Throwable) {
            $versionFile = [
                'builtAt' => Clock::now()->toLocal('Europe/Madrid')->dateTimeString(),
                'hash' => '',
                'type' => 'Development',
                'version' => '',
            ];
        }
        $versionFile['env'] ??= $context->env();
        $versionFile['project'] ??= $context->project();
        $versionFile['migration'] = $migrationVersion;

        if ($this->requestData->hasField('php')) {
            $versionFile['php'] = PHP_VERSION;
        }

        return $this->documentResponse(new ArrayDocument($versionFile));
    }
}
