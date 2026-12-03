<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

require_once( 'TCPDF/tcpdf.php');

class PdfClass {

    public function index($html,$nombre) {
        $pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false);

// set document information.
        $pdf->SetCreator(PDF_CREATOR);
       
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(true);
        $pdf->Footer();

        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
//$pdf->SetMargins(0, 0, 0);
        $pdf->SetMargins(5, 5, 5);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->SetFontSize(10);

        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');

//Close and output PDF document
        $pdf->Output($nombre, 'I');
    }

}
