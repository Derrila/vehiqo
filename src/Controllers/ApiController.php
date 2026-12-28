<?php
declare(strict_types=1);
namespace VehiQo\Controllers;
/** API REST JSON publique : sérialise uniquement les champs autorisés par RG10. */
final class ApiController {public function __construct(private PasseportController $passeport){} public function passeport(string $token):array{$p=$this->passeport->afficher($token);return ['vehicule'=>array_intersect_key($p,array_flip(['marque','modele','annee','carburant','matricule','km_actuel','coherence'])),'interventions'=>$p['historique'],'qr_code'=>$p['qr_url']];} public function reponse(string $token):never{header('Content-Type: application/json; charset=utf-8');header('Cache-Control: public, max-age=60');try{echo json_encode($this->passeport($token),JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);http_response_code(200);}catch(\Throwable $e){http_response_code($e->getCode()===404?404:500);echo json_encode(['erreur'=>'Passeport indisponible.']);}exit;}}
