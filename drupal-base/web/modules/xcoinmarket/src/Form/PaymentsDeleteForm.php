<?php

namespace Drupal\xcoinmarket\Form;

use Drupal\Core\Form\ConfirmFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\Core\Database\Database;

class PaymentsDeleteForm extends ConfirmFormBase {

  public $id;

  public function getFormId() {
    return 'payments_delete_form';
  }

  public function getQuestion() {
    return t('Are you sure you want to delete payment ID %id?', ['%id' => $this->id]);
  }

  public function getCancelUrl() {
    return new Url('xcoinmarket.list');
  }

  public function getConfirmText() {
    return t('Delete');
  }

  public function buildForm(array $form, FormStateInterface $form_state, $id = NULL) {
    $this->id = $id;
    return parent::buildForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    Database::getConnection()->delete('payments')
      ->condition('id', $this->id)
      ->execute();

    \Drupal::messenger()->addMessage(t('Payment deleted.'));
    $form_state->setRedirectUrl($this->getCancelUrl());
  }
}
