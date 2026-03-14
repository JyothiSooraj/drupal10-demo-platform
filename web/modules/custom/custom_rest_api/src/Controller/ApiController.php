<?php

namespace Drupal\custom_rest_api\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Drupal\Core\Controller\ControllerBase;

class ApiController extends ControllerBase {

  public function getData() {

    $data = [
      'status' => 'success',
      'message' => 'Drupal 10 custom API working',
      'developer' => 'Jyothi',
      'skills' => [
        'Drupal',
        'PHP',
        'REST API'
      ]
    ];

    return new JsonResponse($data);

  }

}