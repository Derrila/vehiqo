<?php
declare(strict_types=1);
namespace VehiQo\Services;
/** Produit une URL QR distante vers le passeport public. */
final class QrCodeService {public function __construct(private string $baseUrl){} public function urlPublique(string $token):string{return rtrim($this->baseUrl,'/').'/passeport/'.rawurlencode($token);} public function imageUrl(string $token,int $size=220):string{$size=max(120,min(600,$size));return 'https://api.qrserver.com/v1/create-qr-code/?size='.$size.'x'.$size.'&data='.rawurlencode($this->urlPublique($token));}}
