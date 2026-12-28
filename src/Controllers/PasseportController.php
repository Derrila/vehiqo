<?php
declare(strict_types=1);
namespace VehiQo\Controllers;
use PDO;
use VehiQo\Models\Intervention;
use VehiQo\Services\KilometrageService;
use VehiQo\Services\QrCodeService;
/** Projection publique en liste blanche, sans jointure vers le propriétaire. */
final class PasseportController {public function __construct(private PDO $db,private string $baseUrl){} public function afficher(string $token):array{$s=$this->db->prepare('SELECT v.id_vehicule,v.marque,v.modele,v.annee,v.carburant,v.matricule FROM VEHICULE v WHERE v.public_token=:token AND v.public_actif=1 LIMIT 1');$s->execute(['token'=>$token]);$v=$s->fetch(PDO::FETCH_ASSOC);if(!$v)throw new \RuntimeException('Passeport introuvable.',404);$km=$this->db->prepare('SELECT kilometrage FROM RELEVE_KM WHERE vehicule_id=:v AND est_anomalie=0 ORDER BY date_releve DESC,id_releve_km DESC LIMIT 1');$km->execute(['v'=>$v['id_vehicule']]);$v['km_actuel']=$km->fetchColumn()?:null;$v['historique']=(new Intervention($this->db))->historiquePublic((int)$v['id_vehicule']);$v['coherence']=(new KilometrageService($this->db))->calculerConfiance((int)$v['id_vehicule']);$v['qr_url']=(new QrCodeService($this->baseUrl))->imageUrl($token);unset($v['id_vehicule'],$v['public_token']);return $v;}}
