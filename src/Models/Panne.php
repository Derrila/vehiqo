<?php
declare(strict_types=1);
namespace VehiQo\Models;
use PDO;
final class Panne {public function __construct(private PDO $db){} public function signaler(int $vehiculeId,string $description,?int $interventionId=null):int{$s=$this->db->prepare('INSERT INTO PANNE (vehicule_id,id_intervention,description,date_signalement,statut) VALUES (:v,:i,:d,CURRENT_TIMESTAMP,\'ouverte\')');$s->execute(['v'=>$vehiculeId,'i'=>$interventionId,'d'=>trim($description)]);return (int)$this->db->lastInsertId();}}
