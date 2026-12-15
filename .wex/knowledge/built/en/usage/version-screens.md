# The screens of versions

What a contributor does to a version from its page, for any entity kept in versions (symfony-versions, `usage/versions`).

## The actions

A controller of the application extends `AbstractVersionController`, routes the actions and finds the version:

```php
#[Route(path: '/strategies/{id}/version/', name: 'strategy_version_')]
final class StrategyVersionController extends AbstractVersionController
{
    #[Route(path: self::ROUTE_PUBLISH, name: self::ROUTE_PUBLISH, methods: ['POST'])]
    public function publish(string $id, Request $request, StrategyVersionService $versions): RedirectResponse
    {
        return $this->publishVersion($this->checkVersionToken($this->find($id), $request), $versions);
    }

    protected function redirectToVersion(VersionedEntityInterface $entity): RedirectResponse
    {
        return $this->redirectToRoute('strategy_show', ['id' => $entity->getId()]);
    }
}
```

- `publishVersion()`: frozen from now on;
- `nextVersion()`: the next version of the lineage, a draft copied from this one — `?major=1` raises the major number —, opened at once;
- `archiveVersion($entity, $versions, $label)`: its lineage put away, or taken back.

Each is a form posted with the version's token — `version_token_id(entity)` names it, `checkVersionToken()` refuses a post without it —; what happened is said in a toast on the page reached.

## In a template

- `lineage_versions(entity)`: the versions of its lineage, the latest first — its versions page, the selector of its page;
- `version_token_id(entity)`: what `csrf_token()` is asked for, the forms of its version menu.
