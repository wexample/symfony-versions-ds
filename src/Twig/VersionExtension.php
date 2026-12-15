<?php

namespace Wexample\SymfonyVersionsDs\Twig;

use Doctrine\ORM\EntityManagerInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use Wexample\SymfonyVersions\Interface\VersionedEntityInterface;
use Wexample\SymfonyVersionsDs\Controller\AbstractVersionController;

/**
 * What the page of a version reads of its lineage, whatever the entity kept
 * in versions: the other versions, to go to one, and the token its version
 * menu posts with.
 */
class VersionExtension extends AbstractExtension
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('lineage_versions', $this->getVersions(...)),
            new TwigFunction('version_token_id', AbstractVersionController::getCsrfTokenId(...)),
        ];
    }

    /**
     * The versions of the entity's lineage, the latest first.
     *
     * @return list<VersionedEntityInterface>
     */
    public function getVersions(VersionedEntityInterface $entity): array
    {
        return $this->entityManager->getRepository($entity::class)->findVersionsOfLineage($entity->getLineage());
    }
}
