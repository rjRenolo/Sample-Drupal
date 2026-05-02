<?php

namespace Drupal\my_first_module;

use Drupal\Core\Entity\EntityTypeManagerInterface;

class NodeHelper {
  protected EntityTypeManagerInterface $entityTypeManager;

  public function __construct(EntityTypeManagerInterface $em){
    $this->entityTypeManager = $em;
  }

  public function getLatestNodes(int $count = 5){
    $storage = $this->entityTypeManager->getStorage('node');
    $node_ids = $storage->getQuery()
      ->accessCheck(true)
      ->sort('created', 'DESC')
      ->range(0, $count)
      ->execute();

    return $storage->loadMultiple($node_ids);
  }

}