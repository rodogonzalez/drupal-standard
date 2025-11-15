<?php

namespace Drupal\pagacrypto\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

class SettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['pagacrypto.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'pagacrypto_settings_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('pagacrypto.settings');

    $form['BLOCKCHAIN_API_CHECK'] = [
      '#type' => 'textfield',
      '#title' => $this->t('BLOCKCHAIN_API_CHECK'),
      '#default_value' => $config->get('BLOCKCHAIN_API_CHECK') ?: '',
      '#required' => TRUE,
      '#description' => $this->t('BLOCKCHAIN_API_CHECK'),
    ];

    $form['OKTOKEN_API_KEY'] = [
      '#type' => 'textfield',
      '#title' => $this->t('OKTOKEN_API_KEY'),
      '#default_value' => $config->get('OKTOKEN_API_KEY') ?: '',
      '#required' => TRUE,
      '#description' => $this->t('OKTOKEN_API_KEY'),
    ];

    $form['LTC_WALLET'] = [
      '#type' => 'textfield',
      '#title' => $this->t('LTC_WALLET'),
      '#default_value' => $config->get('LTC_WALLET') ?: '',
      '#required' => TRUE,
      '#description' => $this->t('LTC_WALLET'),
    ];



    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('pagacrypto.settings')
      ->set('OKTOKEN_API_KEY', $form_state->getValue('OKTOKEN_API_KEY'))
      ->set('BLOCKCHAIN_API_CHECK', $form_state->getValue('BLOCKCHAIN_API_CHECK'))
      ->set('LTC_WALLET', $form_state->getValue('LTC_WALLET'))
      ->save();

    parent::submitForm($form, $form_state);
  }

}
