<?php

declare(strict_types=1);

namespace Drupal\navigation_top_bar_reset\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Hook\Attribute\RemoveHook;
use Drupal\navigation_top_bar_reset\TopBarRemover;
use Drupal\navigation\Hook\NavigationHooks;

/**
 * Removes the Navigation top bar and restores the standard page tabs.
 *
 * The left Navigation sidebar is kept.
 */
class NavigationTopBarResetHooks {

  /**
   * Restores standard local task tabs on the page.
   *
   * Removes core Navigation's hook_block_build_local_tasks_block_alter(),
   * which hides the tabs and shows them in the top bar instead.
   */
  #[RemoveHook('block_build_local_tasks_block_alter', class: NavigationHooks::class, method: 'blockBuildLocalTasksBlockAlter')]
  public function restoreLocalTasks(): void {}

  /**
   * Implements hook_top_bar_item_alter().
   *
   * Removes the duplicate page actions ("…") drop-down from the top bar. Its
   * top bar item ID is "page_actions" (core's PageActions plugin). The page
   * title and Published/Unpublished badge ("page_context") are kept.
   */
  #[Hook('top_bar_item_alter')]
  public function topBarItemInfoAlter(array &$definitions): void {
    unset($definitions['page_actions']);
  }

  /**
   * Implements hook_element_info_alter().
   *
   * Hides the Navigation top bar (page title and Published/Unpublished
   * badge), which the page itself already shows. The top bar is its own
   * render element type ("top_bar"), so this hides it wherever it is added,
   * without touching the sidebar (a different element).
   */
  #[Hook('element_info_alter')]
  public function elementInfoAlter(array &$info): void {
    if (isset($info['top_bar'])) {
      $info['top_bar']['#pre_render'][] = [TopBarRemover::class, 'preRender'];
    }
  }

}
