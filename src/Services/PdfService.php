<?php
declare(strict_types=1);
namespace VehiQo\Services;
/** Export optionnel si dompdf/dompdf est installé. */
final class PdfService {public function telecharger(string $html,string $nom='passeport.pdf'):void{if(!class_exists(\Dompdf\Dompdf::class))throw new \RuntimeException('Installer dompdf/dompdf pour activer l’export PDF.');$pdf=new \Dompdf\Dompdf();$pdf->loadHtml($html,'UTF-8');$pdf->setPaper('A4');$pdf->render();$pdf->stream($nom,['Attachment'=>true]);}}
