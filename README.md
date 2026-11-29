# Navigation Top Bar Reset (navigation_top_bar_reset)

For sites using Drupal core's **Navigation** module (the left sidebar and top
bar).

- **Removes the top bar** (the strip with the page title and the
  Published/Unpublished badge). The left Navigation sidebar is kept.
- **Restores the standard page tabs** (View, Edit, Delete, Revisions, and
  module tabs such as Manage Registrations) on the page, instead of in the top
  bar.
- **Removes the page actions ("…") drop-down** from the top bar (in case the
  top bar is shown again).

## Requirements

Drupal 11.2 or later, or Drupal 12, with the Navigation module.

## Install with Composer

The module isn't on Drupal.org, so add its GitHub repository to the site
first, then require it:

```
composer config repositories.navigation_top_bar_reset vcs https://github.com/waynelevin/navigation_top_bar_reset
composer require waynelevin/navigation_top_bar_reset:^1.0
drush en navigation_top_bar_reset -y
drush cr
```

On DDEV, put `ddev` in front of each command, eg
`ddev composer require waynelevin/navigation_top_bar_reset:^1.0`.

It installs into `web/modules/custom/navigation_top_bar_reset` (package type
`drupal-custom-module`). Commit `composer.json` and `composer.lock`, then
deploy as usual; a deployment that runs `composer install` fetches it.

To update to a newer release: `composer update waynelevin/navigation_top_bar_reset`.

## Install by hand

1. Copy the `navigation_top_bar_reset` folder to `web/modules/custom/`.
2. Enable it: `drush en navigation_top_bar_reset`, or Extend in the admin.
3. Clear caches: `drush cr`.

Make sure the theme shows the **Primary tabs** block (Structure → Block
layout); front-end themes such as Olivero do by default.

## How it works

`src/Hook/NavigationTopBarResetHooks.php`:

- `#[RemoveHook]` removes Navigation's
  `hook_block_build_local_tasks_block_alter()`, which hides the tabs.
- `hook_top_bar_item_alter()` removes the `page_actions` top bar item (the
  "…" drop-down). Core also only hides the tabs while that item exists, so
  removing it restores the tabs on its own as well.
- `hook_element_info_alter()` adds a pre-render callback (`src/TopBarRemover.php`)
  to the `top_bar` render element (the top bar), so it renders as nothing
  wherever it is added; the sidebar is a different element, so it stays.
