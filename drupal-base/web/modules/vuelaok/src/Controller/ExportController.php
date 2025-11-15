<?php

namespace Drupal\vuelaok\Controller;

use Drupal\Core\Controller\ControllerBase;

use Symfony\Component\HttpFoundation\Response;

/**
 * Defines HelloController class.
 */

class ExportController extends ControllerBase
{

  private function createSlug($str, $delimiter = '-'){

    $slug = strtolower(trim(preg_replace('/[\s-]+/', $delimiter, preg_replace('/[^A-Za-z0-9-]+/', $delimiter, preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $str))))), $delimiter));
    return $slug;

} 

  private function convert_url ($path){
    return  str_replace("public://", "https://www.vuelaok.com/sites/vuelaok.com/files/",$path);


  }
  /**

   */

  public function generate_result()
  {

    $query = \Drupal::entityQuery('node')
      ->accessCheck(TRUE)
      ->condition('type', 'paises');

    $entity_ids = $query->execute();
    $paises = \Drupal::entityTypeManager()->getStorage('node')->loadMultiple($entity_ids);
    $result_return = [];


    foreach ($paises as $nodo_pais) {

      $country = $nodo_pais->nid->value;


      if (!isset($nodo_pais->field_bandera)) {
        $uri_flag = null;
      } else {
        $uri_flag = $this->convert_url($nodo_pais->field_bandera->entity->getFileUri());
      }

      if (!isset($nodo_pais->field_mapa_en_el_mundo)) {
        $uri_map = null;
      } else {

        foreach ($nodo_pais->field_mapa_en_el_mundo->getValue() as $value_map) {

          $file = \Drupal\file\Entity\File::load($value_map['target_id']);
          $uri_map = $this->convert_url($file->getFileUri());
          break;
        }
      }

      $uri_videos = [];

      foreach ($nodo_pais->field_video_info->getValue() as $value_video) {

        $value_video['input'] =   str_replace("watch?v=", "embed/", $value_video['input']);        

        $uri_videos[] = $value_video['input'];
      }

      $query = \Drupal::entityQuery('node')
        ->accessCheck(TRUE)
        ->condition('type', 'divisiones_territoriales')
        ->condition('field_pais', $country);

      $nids = $query->execute();

      $divisiones_territoriales = \Drupal::entityTypeManager()->getStorage('node')->loadMultiple($nids);

      $country_parts = [];

      foreach ($divisiones_territoriales as $country_part) {

        $fotografias = [];
        $videos = [];

        foreach ($country_part->field_fotografias_region->getValue() as $fotografia) {

          $file = \Drupal\file\Entity\File::load($fotografia['target_id']);
          $fotografias[] = $this->convert_url($file->getFileUri());
        }

        foreach ($country_part->field_video_region->getValue() as $video) {

          $video['input'] =   str_replace("watch?v=", "embed/", $video['input']);
          $videos[] = $video['input'];
        }


        
        $query = \Drupal::entityQuery('node')
        ->accessCheck(TRUE)
        ->condition('type', 'destinos')
        ->condition('field_departamento_provincia', $country_part->nid->value);

        $nids = $query->execute();

        $rs_destinos  = \Drupal::entityTypeManager()->getStorage('node')->loadMultiple($nids);
        $destinos=[];

        foreach ($rs_destinos as $destino){

          $pictures = [];

          foreach ($destino->field_destinos_fotografias->getValue() as $fotografia) {

            $file = \Drupal\file\Entity\File::load($fotografia['target_id']);
            $pictures[] = $this->convert_url($file->getFileUri());
          }


          
          $videos_destino=[];

          foreach ($destino->field_video->getValue() as $videox) {
            $videox['input'] =   str_replace("watch?v=", "embed/", $videox['input']);
            $videos_destino[] = $videox['input'];
          }
 

          $destinos[]=[
            'name'=>$destino->title->value,
            'slug'=> $this->createSlug($destino->title->value),
            'description'=> $destino->body->value,            
            'pictures'=>$pictures,
            'videos'=> $videos_destino

          ];


        }


        $country_parts[] = [
          'name' => $country_part->title->value,
          'slug'=> $this->createSlug($country_part->title->value),
          'description' => $country_part->field_descripcion->value,
          'pictures' => $fotografias,
          'videos' => $videos,
          'destinations'=>$destinos

        ];
      }




      $query = \Drupal::entityQuery('node')
        ->accessCheck(TRUE)
        ->condition('type', 'aerolineas')
        ->condition('field_paises', $country, 'IN');

      $nids = $query->execute();

      $rs_aerolineas = \Drupal::entityTypeManager()->getStorage('node')->loadMultiple($nids);
      $aerolineas = [];
      foreach ($rs_aerolineas as $aerolinea) {       


        if (!isset($aerolinea->field_logo_aerolinea)) {
          $logo = null;
        } else {          
          foreach ($aerolinea->field_logo_aerolinea->getValue() as $logos){
            $file = \Drupal\file\Entity\File::load($logos['target_id']);
            $logo = $this->convert_url($file->getFileUri());
          }
          
        }

        $url = $aerolinea->field_link_aerolinea->getValue()[0]['uri'];

        $aerolineas[] = [
          'name' => $aerolinea->title->value,
          'link' => $url,
          'logo' => $logo,
          'description' => $aerolinea->body->value
        ];
      }


      $result_return[] = [
        'id' => $country,
        'name' => $nodo_pais->title->value,
        'slug'=> $this->createSlug($nodo_pais->title->value),
        'flag' => $uri_flag,
        'description' => $nodo_pais->field_body->getValue(),
        'politics' => $nodo_pais->field_politicas_covid19->getValue(),        
        'phone_code' => $nodo_pais->field_codigo_telefono->getValue(),
        'map' => $uri_map,
        'video_links' => $uri_videos,
        'country_parts' => $country_parts,
        'airlines' => $aerolineas

      ];
    }

    $response = new Response(json_encode($result_return));
    $response->headers->set('Content-Type', 'application/json');
    return $response;
  }
}
