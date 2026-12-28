<?php
declare(strict_types=1);
namespace VehiQo\Models;
use PDO;
final class ReleveKm {public function __construct(private PDO $db){} public function dernier(int $vehiculeId):?array{$s=$this->db->prepare('SELECT * FROM RELEVE_KM WHERE vehicule_id=:v ORDER BY date_releve DESC,id_releve_km DESC LIMIT 1');$s->execute(['v'=>$vehiculeId]);return $s->fetch(PDO::FETCH_ASSOC)?:null;} public function enregistrer(int $vehiculeId,int $km,bool $anomalie,int $garageId,?int $interventionId=null):int{$s=$this->db->prepare('INSERT INTO RELEVE_KM (vehicule_id,garage_id,id_intervention,kilometrage,date_releve,est_anomalie) VALUES (:v,:g,:i,:km,CURRENT_TIMESTAMP,:a)');$s->execute(['v'=>$vehiculeId,'g'=>$garageId,'i'=>$interventionId,'km'=>$km,'a'=>(int)$anomalie]);return (int)$this->db->lastInsertId();}}
