<?php

declare(strict_types=1);

namespace Drupal\navigation_top_bar_reset;

use Drupal\Core\Security\TrustedCallbackInterface;

/**
 * Stops the Navigation top bar render element from rendering.
 *
 * Added as a #pre_render callback of the "top_bar" element by
 * NavigationTopBarResetHooks::elementInfoAlter(). Setting #printed in a #pre_render
 * callback aborts rendering ("#access" in element info is too late: Drupal
 * checks access before it merges an element type's defaults).
 */
final class TopBarRemover implements TrustedCallbackInterface {

  /**
   * Marks the top bar as printed, so it renders as nothing.
   */
  public static function preRender(array $element): array {
    $element['#printed'] = TRUE;
    return $element;
  }

  /**
   * {@inheritdoc}
   */
  public static function trustedCallbacks(): array {
    return ['preRender'];
  }

}
