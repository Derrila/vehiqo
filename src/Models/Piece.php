<?php
declare(strict_types=1);
namespace VehiQo\Models;
use PDO;
final class Piece {public function __construct(private PDO $db){} public function disponibles():array{return $this->db->query('SELECT id_piece,nom,reference,prix_unitaire FROM PIECE WHERE actif=1 ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC);} public function ajouterALigne(int $interventionId,int $pieceId,int $quantite,float $prix):void{if($quantite<1||$prix<0)throw new \InvalidArgumentException('Quantité ou prix invalide.');$s=$this->db->prepare('INSERT INTO INTERVENTION_PIECE (id_intervention,id_piece,quantite,prix_unitaire) VALUES (:i,:p,:q,:prix)');$s->execute(['i'=>$interventionId,'p'=>$pieceId,'q'=>$quantite,'prix'=>$prix]);}}
