<?php

namespace Wexample\SymfonyVersionsDs\Twig;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use Wexample\SymfonyVersions\Interface\VersionedEntityInterface;
use Wexample\SymfonyVersionsDs\Controller\AbstractVersionController;

/**
 * What the page of a version reads of its lineage, whatever the entity kept
 * in versions: the other versions, to go to one, the token its version menu
 * posts with, and the props of its `version-field` all at once.
 */
class VersionExtension extends AbstractExtension
{
    /** The labels of `version-field`, by key; a page overrides one (`labels`). */
    public const string TRANS_DOMAIN = 'WexampleSymfonyVersionsDsBundle.components.version-field.version-field::';

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UrlGeneratorInterface $urlGenerator,
        private readonly CsrfTokenManagerInterface $csrfTokenManager,
        private readonly TranslatorInterface $translator,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('lineage_versions', $this->getVersions(...)),
            new TwigFunction('version_token_id', AbstractVersionController::getCsrfTokenId(...)),
            new TwigFunction('version_field', $this->versionField(...)),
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

    /**
     * The props of `version-field` for the version opened: its lineage's
     * versions, each the address of its page (`route`, its `parameters`
     * plus the version's id under `id`); its state; and, in its menu, what
     * is done to it — downloaded (`download`, an address), and when
     * `editable`, the actions of `actions` (the route prefix of an
     * AbstractVersionController, its routes taking the page's parameters):
     * a draft published — asked first —, the next version made, the lineage
     * put away or taken back. `items`, the page's own, open the menu — what
     * is done with a version there, deployed. `labels` overrides a label by
     * its key — an archive confirm saying what else stops.
     *
     * @param array{id?: string, actions?: ?string, editable?: bool, download?: ?string, items?: list<array<string, mixed>>, labels?: array<string, string>} $options
     */
    public function versionField(
        VersionedEntityInterface $entity,
        string $route,
        array $parameters = [],
        array $options = [],
    ): array {
        $idParameter = $options['id'] ?? 'id';
        $labels = $options['labels'] ?? [];
        $label = fn (string $key): string => $labels[$key] ?? $this->translator->trans(self::TRANS_DOMAIN.$key);
        $page = fn (VersionedEntityInterface $version): string => $this->urlGenerator->generate(
            $route,
            [$idParameter => (string) $version->getId()] + $parameters,
        );

        $items = $options['items'] ?? [];

        if ($items) {
            $items[] = ['separator' => true];
        }

        if ($download = $options['download'] ?? null) {
            $items[] = ['icon' => 'ph:bold/download-simple', 'label' => $label('download'), 'href' => $download];
        }

        if (($actions = $options['actions'] ?? null) && ($options['editable'] ?? true)) {
            $items = [...$items, ...$this->actionItems($entity, $actions, [$idParameter => (string) $entity->getId()] + $parameters, $label)];
        }

        return [
            'label' => $label('versions'),
            'value' => $page($entity),
            'options' => array_map(
                static fn (VersionedEntityInterface $version): array => [
                    'value' => $page($version),
                    'label' => 'v'.$version->getTwoLevelVersionString(),
                ],
                $this->getVersions($entity),
            ),
            'actionsLabel' => $label('actions'),
            'items' => $items,
            'state' => match (true) {
                $entity->isArchived() => ['tone' => 'warning', 'label' => $label('state.archived')],
                $entity->isPublished() => ['tone' => 'success', 'label' => $label('state.published'), 'glyph' => 'ph:bold/planet'],
                default => ['tone' => 'info', 'label' => $label('state.draft')],
            },
        ];
    }

    /** @return list<array<string, mixed>> */
    private function actionItems(VersionedEntityInterface $entity, string $actions, array $parameters, \Closure $label): array
    {
        $token = $this->csrfTokenManager->getToken(AbstractVersionController::getCsrfTokenId($entity))->getValue();
        $post = fn (string $action, array $extra = []): array => [
            'href' => $this->urlGenerator->generate($actions.$action, $parameters + $extra),
            'method' => 'post',
            'token' => $token,
        ];
        $items = [['separator' => true]];

        if (! $entity->isPublished()) {
            $items[] = [
                'icon' => 'ph:bold/play',
                'label' => $label('publish'),
                'confirm' => ['message' => $label('publish_confirm')],
            ] + $post(AbstractVersionController::ROUTE_PUBLISH);
        }

        $items[] = ['icon' => 'ph:bold/git-branch', 'label' => $label('next_minor'), 'busy' => true] + $post(AbstractVersionController::ROUTE_NEXT);
        $items[] = ['icon' => 'ph:bold/git-fork', 'label' => $label('next_major'), 'busy' => true] + $post(AbstractVersionController::ROUTE_NEXT, ['major' => 1]);
        $items[] = ['separator' => true];
        $items[] = [
            'icon' => $entity->isArchived() ? 'ph:bold/archive-box' : 'ph:bold/archive',
            'label' => $label($entity->isArchived() ? 'unarchive' : 'archive'),
            'confirm' => $entity->isArchived() ? null : ['message' => $label('archive_confirm')],
        ] + $post(AbstractVersionController::ROUTE_ARCHIVE);

        return $items;
    }
}
