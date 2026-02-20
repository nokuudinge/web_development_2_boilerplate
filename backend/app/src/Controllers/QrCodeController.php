<?php

namespace App\Controllers;
use App\Framework\Controller;
use chillerlan\QRCode\QRCode;

class QrCodeController extends Controller
{

    public function index()
    {
        // 1. This method gets invoked when the following route is requested: http://localhost/qr?text=helloworld
        $data = $_GET['text'] ?? 'http://localhost/qr?text=helloworld';

        // 2. This method should output the text in the GET text param as a QR code        
        echo '<img src="' . (new QRCode())->render($data) . '" alt="QR Code" />';

    }

}