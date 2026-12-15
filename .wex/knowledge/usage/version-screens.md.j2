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

## The field

`version-field` — in a page's bar, a board's toolbar — shows the version opened: its state (draft, published, archived) before it, its lineage's versions to go to, and the menu of what is done to it. `version_field()` builds its props:

```twig
{{ vue(render_pass, '@WexampleSymfonyVersionsDsBundle/components/version-field', {
    version: version_field(strategy, 'strategy_show', {}, {
        actions: 'strategy_version_',              # the AbstractVersionController's route prefix
        editable: is_granted('ROLE_USER'),          # else no action, the versions still listed
        download: path('strategy_export', { id: strategy.id }),
        items: [{ icon: 'ph:bold/rocket-launch', label: 'Deploy…', href: path('deployment_new', { strategy: strategy.id }), target: 'modal' }],
        labels: { archive_confirm: '…' },           # a label of its own
    }),
}) }}
```

- `route` and its `parameters`: the page of a version, its id under `id` (option `id` to name it otherwise — `pipeline`); the actions take the same parameters;
- the menu: the page's own first (`items`, as button-menu takes them), then downloaded (`download`), then for `editable` — a draft published, asked first; the next version, minor or major; the lineage archived, asked first, or taken back;
- its labels translated (`version-field.trans.yml`), each overridden by `labels`.

An agent reads it by its contract (`version-field.ai.yml`): the versions by their numbers, the one opened, another opened.

## In a template

- `version_field(entity, route, parameters, options)`: the props of `version-field`, above;
- `lineage_versions(entity)`: the versions of its lineage, the latest first — its versions page, the selector of its page;
- `version_token_id(entity)`: what `csrf_token()` is asked for, the forms of its version menu.
