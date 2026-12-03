<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Http\Clases;

require_once(base_path() . '/app/Http/Clases/TCPDF/tcpdf.php');

class PdfClass extends \TCPDF {

    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-20);
        // Set font
        $html = '<table border="0" align="center" ><tr>
        <td style="font-size:11px;">Ready On Line Box</td>
    </tr>
    <tr>
        <td style="font-size:11px;">Eduardo Racines y Garcia Moreno</td>
    </tr>
    <tr>
        <td style="font-size:11px;">Quito - Ecuador / 0998010315</td>
    </tr>
    
    <tr>
        <td style="font-size:11px;">https://www.readyonlinebox.com / servicioalcliente@readyonlinebox.com</td>
    </tr>
	</table>';
        $this->writeHTML($html, true, false, true, false, '');
    }

    public function warehouse($htmls, $warehouse) {



        $pdf = new PdfClass('P', PDF_UNIT, 'A5', true, 'UTF-8', false);

// set document information.
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Ready Online Ligistic');
        $pdf->SetTitle('Warehouse');
        /* $pdf->SetSubject('TCPDF Tutorial');
          $pdf->SetKeywords('TCPDF, PDF, example, test, guide');
         */

        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(true);
        $pdf->Footer();

        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
//$pdf->SetMargins(0, 0, 0);
        $pdf->SetMargins(5, 5, 5);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        for ($i = 0; $i < count($htmls); $i++) {
            $pdf->AddPage();

// output the HTML content

            $style = array(
                'position' => '',
                'align' => 'C',
                'stretch' => false,
                'fitwidth' => true,
                'cellfitalign' => '',
                'border' => false,
                'hpadding' => 'auto',
                'vpadding' => 'auto',
                'fgcolor' => array(0, 0, 0),
                'bgcolor' => false, //array(255,255,255),
                'text' => true,
                'font' => 'helvetica',
                'fontsize' => 8,
                'stretchtext' => 4
            );

            $pdf->write1DBarcode($warehouse[$i], 'C128', 1, 3, 80, 15, 0.4, $style, 'M');

            $pdf->write1DBarcode($warehouse[$i], 'C128', 200, 10, 80, 15, 0.4, $style, 'M');
            $pdf->writeHTML($htmls[$i], true, false, true, false, '');
        }

//Close and output PDF document
        $pdf->Output('example_002.pdf', 'I');

//============================================================+
// END OF FILE
    }

}
