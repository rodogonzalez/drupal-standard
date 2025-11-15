<?php

namespace Drupal\pagacrypto\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Database\Database;
use Symfony\Component\HttpFoundation\RedirectResponse;

class OrderPaymentForm extends FormBase {

  public function getFormId() {
    return 'payments_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state, $id = NULL) {
    $record = [];

    if ($id) {
      $record = Database::getConnection()
        ->select('payments', 'p')
        ->fields('p')
        ->condition('id', $id)
        ->execute()
        ->fetchAssoc();
    }

    $form['id'] = [
      '#type' => 'hidden',
      '#value' => $record['id'] ?? NULL,
    ];

    $form['amount'] = [
      '#type' => 'number',
      '#title' => $this->t('Amount'),
      '#default_value' => $record['amount'] ?? '',
      '#required' => TRUE,
    ];

    $form['description'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Description'),
      '#default_value' => $record['description'] ?? '',
    ];

    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $id ? $this->t('Update') : $this->t('Save'),
    ];

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {

dd('Hola , poner el QR para el deposito de ese monto');

    $conn = Database::getConnection();
    $fields = [
      'amount' => $form_state->getValue('amount'),
      'description' => $form_state->getValue('description'),
      'created' => time(),
    ];

    if ($form_state->getValue('id')) {
      $conn->update('payments')
        ->fields($fields)
        ->condition('id', $form_state->getValue('id'))
        ->execute();
      \Drupal::messenger()->addMessage('Payment updated.');
    } else {
      $conn->insert('payments')->fields($fields)->execute();
      \Drupal::messenger()->addMessage('Payment saved.');
    }

    $form_state->setRedirect('pagacrypto.list');
  }
}
