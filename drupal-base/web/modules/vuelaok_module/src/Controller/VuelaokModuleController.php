<?php

namespace Drupal\vuelaok_module\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Returns responses for vuelaok_module routes.
 */
class VuelaokModuleController extends ControllerBase {

  /**
   * Builds the response.
   */
  public function build() {

    $build['content'] = [
      '#type' => 'item',
      '#markup' => $this->t('It works!'),
    ];

    return $build;
  }

}
