<?php

use App\Models\PartnerModel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Dompdf\Dompdf;


function createQrImg($user_qr)
{
    $options = new QROptions([
        'version'    => 5,
        'outputType' => QRCode::OUTPUT_MARKUP_SVG,
        'svgOpacity' => '1',
    ]);

    $qr = new QRCode($options);

    return $qr->render($user_qr);
}

function createCertificatePdf($data, $stream = TRUE)
{
    // PDF
    $dompdf  = new Dompdf();

    // QR-Code
    $options = new QROptions([
        'version'    => 5,
        'outputType' => QRCode::OUTPUT_MARKUP_SVG,
        'svgOpacity' => '1',
    ]);

    $qr = new QRCode($options);

    // zusätliche sicherheit für gespeicherte pdfs
    if ($data[0]->result != NULL)
    {
        // Images / Logo
        $cLogoPath = '../public/bootstrap/assets/img/logo_name_claim.png';
        $cLogoType = pathinfo($cLogoPath, PATHINFO_EXTENSION);
        $cLogoData = file_get_contents($cLogoPath);
        $cLogoBase64 = 'data:image/' . $cLogoType . ';base64,' . base64_encode($cLogoData);

        // Partnerlogo, wenn vorhanden
        $partners = new PartnerModel();
        $partner = $partners->select('secret')->find($data[0]->partner_id);

        $pLogoPath = '../public/partner/'.$partner->secret.'/logo.png';
        $pLogoType = pathinfo($pLogoPath, PATHINFO_EXTENSION);
        if (is_file($pLogoPath))
        {
            $pLogoData = file_get_contents($pLogoPath);
            $pLogoBase64 = 'data:image/' . $pLogoType . ';base64,' . base64_encode($pLogoData);
        }
        else
            $pLogoBase64 = '';

        // QR-Code-bild
        $data[0]->order_qr_img = $qr->render(base_url().'/verification/result/'.$data[0]->order_qr);

        // Sending data to view file
        // setting paper to portrait
        // render
        $dompdf->loadHtml(view('proband/pdf/zertifikat', ['result' => readableKeys($data), 'logo' => ['capplife' => $cLogoBase64, 'partner' => $pLogoBase64]]));
        $dompdf->setPaper('A4');
        $dompdf->render();

        // Download pdf
        if ($stream == 'TRUE')
        {
            $dompdf->stream("Zertifikat $data[0]->proband_name");
        }
        // store localy
        else
        {
            helper('filesystem');

            // check for directory of this order
            $path = 'zertifikat/'.$data[0]->order_qr;

            if(!is_dir($path))
            {
                mkdir($path,0777,TRUE);
            }

            // write file
            // if false, write error
            if (!write_file($path.'/Zertifikat '.$data[0]->proband_name.'.pdf', $dompdf->output()))
            {
                return FALSE;
            }
            else
                return TRUE;
        }
    }
    else
        return 'PDF konnte nicht erstellt werden! ';

};

function createProbenPdf($data)
{
    $dompdf  = new Dompdf();

    // Prepare label
    foreach ($data AS $key => $value)
    {
        $data[$key] = createQrImg($value);
    }

    $dompdf->loadHtml(view('dashboard/testcenter/pdf/codes', ['code' => $data]));
    $dompdf->setPaper(array(0, 0, 90, 161), 'landscape');
    $dompdf->render();

    $dompdf->stream('Labels');
};

function createTestPdf($test)
{
    $dompdf  = new Dompdf();

    $test[0]->zulassungQr = createQrImg($test[0]->zulassung);

    $dompdf->loadHtml(view('dashboard/tests/pdf/code', ['code' => $test]));
    $dompdf->setPaper(array(0, 0, 90, 161), 'landscape');
    $dompdf->render();

    $dompdf->stream('Label');
}


function createProbandPdf($proband) {

    $dompdf  = new Dompdf();

    $proband->qrCodeImage = createQrImg($proband->user_qr);

    $dompdf->loadHtml(view('dashboard/testcenter/pdf/customer', ['proband' => $proband]));
    $dompdf->setPaper(array(0, 0, 90, 161), 'landscape');
    $dompdf->render();

    $dompdf->stream('Proband');
}