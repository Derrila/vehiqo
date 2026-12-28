<?php
declare(strict_types=1);
namespace VehiQo\Exceptions;
use RuntimeException;
/** Signal métier d'un kilométrage inférieur au dernier relevé. */
final class KmIncoherentException extends RuntimeException { public function __construct(public readonly int $saisi, public readonly int $dernier){parent::__construct("Kilométrage incohérent : {$saisi} km est inférieur au dernier relevé ({$dernier} km).",422);} }
