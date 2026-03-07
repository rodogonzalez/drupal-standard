<?php

namespace Drupal\xcoinmarket\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Database\Database;
use Drupal\Core\Link;
use Drupal\Core\Url;

class PaymentsCrudController extends ControllerBase {

  public function list() {
    $header = [
      'id' => 'ID',
      'amount' => 'Amount',
      'description' => 'Description',
      'operations' => 'Operations',
    ];

    $query = Database::getConnection()->select('payments', 'p')
      ->fields('p', ['id', 'amount', 'description']);
    $results = $query->execute()->fetchAll();

    $rows = [];
    foreach ($results as $record) {
      $edit = Link::fromTextAndUrl('Edit', Url::fromRoute('xcoinmarket.edit', ['id' => $record->id]))->toString();
      $delete = Link::fromTextAndUrl('Delete', Url::fromRoute('xcoinmarket.delete', ['id' => $record->id]))->toString();
      $rows[] = [
        'id' => $record->id,
        'amount' => $record->amount,
        'description' => $record->description,
        'operations' => [
          'data' => [
            '#markup' => $edit . ' | ' . $delete,
          ],
        ],
      ];
    }

    $build['table'] = [
      '#type' => 'table',
      '#header' => $header,
      '#rows' => $rows,
      '#empty' => $this->t('No payments found'),
    ];

    $build['add_link'] = [
      '#type' => 'link',
      '#title' => $this->t('Add Payment'),
      '#url' => Url::fromRoute('xcoinmarket.add'),
      '#attributes' => ['class' => ['button', 'button--primary']],
    ];

    return $build;
  }
}
