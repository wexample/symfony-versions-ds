<?php

namespace Wexample\SymfonyVersionsDs\Controller;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Wexample\Helpers\Helper\TextHelper;
use Wexample\SymfonyLoader\Controller\AbstractPagesController;
use Wexample\SymfonyVersions\Interface\VersionedEntityInterface;
use Wexample\SymfonyVersions\Service\AbstractVersionService;

/**
 * What a contributor does to a version from its page — publish it, make the
 * next one, put its lineage away or take it back —, whatever the entity
 * kept in versions: each a form posted with its token, then back to a page
 * of the version. The concrete controller routes the three actions, finds
 * the version and says where to go back.
 */
abstract class AbstractVersionController extends AbstractPagesController
{
    final public const string ROUTE_PUBLISH = 'publish';

    final public const string ROUTE_NEXT = 'next';

    final public const string ROUTE_ARCHIVE = 'archive';

    /** The token every form of a version's menu carries: `<entity>_version_<id>`. */
    public static function getCsrfTokenId(VersionedEntityInterface $entity): string
    {
        return TextHelper::toSnake((new \ReflectionClass($entity))->getShortName()).'_version_'.$entity->getId();
    }

    abstract protected function redirectToVersion(VersionedEntityInterface $entity): RedirectResponse;

    /** The version frozen: from now on, changing it is making the next one. */
    protected function publishVersion(VersionedEntityInterface $entity, AbstractVersionService $versions): RedirectResponse
    {
        $versions->publish($entity);
        $this->notify('success', sprintf('Version %s published', $entity->getTwoLevelVersionString()));

        return $this->redirectToVersion($entity);
    }

    /** The next version of the lineage, a copy of this one — `major` raises the major number. */
    protected function nextVersion(VersionedEntityInterface $entity, AbstractVersionService $versions, Request $request): RedirectResponse
    {
        $next = $versions->createNextVersion($entity, major: $request->query->getBoolean('major'));
        $this->notify('success', sprintf('Version %s created, a draft', $next->getTwoLevelVersionString()));

        return $this->redirectToVersion($next);
    }

    /** Put away, out of the lists — or taken back. */
    protected function archiveVersion(VersionedEntityInterface $entity, AbstractVersionService $versions, string $label): RedirectResponse
    {
        $versions->toggleArchived($entity);
        $this->notify('success', $entity->isArchived() ? $label.' archived' : $label.' taken back from the archive');

        return $this->redirectToVersion($entity);
    }

    /** The version a form of its menu names, refused without the menu's token. */
    protected function checkVersionToken(VersionedEntityInterface $entity, Request $request): VersionedEntityInterface
    {
        if (! $this->isCsrfTokenValid(self::getCsrfTokenId($entity), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        return $entity;
    }

    /**
     * Said in a toast on the page the redirect reaches (the design system's
     * toast stack reads the flashes), once.
     */
    protected function notify(string $type, string $message): void
    {
        $this->addFlash($type, ['type' => $type, 'message' => $message]);
    }
}
