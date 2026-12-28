<?php
declare(strict_types=1);
namespace VehiQo\Services;
use PDO;
use VehiQo\Models\ReleveKm;
use VehiQo\Exceptions\KmIncoherentException;
/** Contrôle et historise tous les relevés, anomalies comprises. */
final class KilometrageService {private ReleveKm $releves;public function __construct(private PDO $db){$this->releves=new ReleveKm($db);} public function verifierEtEnregistrerKm(int $vehiculeId,int $garageId,int $km,?int $interventionId=null):int{if($km<0)throw new \InvalidArgumentException('Le kilométrage doit être positif.');$dernier=$this->releves->dernier($vehiculeId);$anomalie=$dernier!==null&&$km<(int)$dernier['kilometrage'];$id=$this->releves->enregistrer($vehiculeId,$km,$anomalie,$garageId,$interventionId);if($anomalie)throw new KmIncoherentException($km,(int)$dernier['kilometrage']);return $id;} public function calculerConfiance(int $vehiculeId):array{$s=$this->db->prepare('SELECT COUNT(*) total,SUM(est_anomalie) anomalies FROM RELEVE_KM WHERE vehicule_id=:v');$s->execute(['v'=>$vehiculeId]);$r=$s->fetch(PDO::FETCH_ASSOC)?:['total'=>0,'anomalies'=>0];$total=(int)$r['total'];$a=(int)($r['anomalies']??0);return ['score'=>$total?max(0,(int)round(100*(1-$a/$total))):100,'coherent'=>$a===0,'anomalies'=>$a,'total'=>$total];}}
