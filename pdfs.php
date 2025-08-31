<?php

$pdf_directory = '/mnt/nas/secure-files/pdfs/';
$allowed_files = [
    'cv' => $pdf_directory.'CV.pdf',
    'aud' => $pdf_directory.'2020.pdf'
];

$file_key = $_GET['file'] ?? '';

if (!isset($allowed_files[$file_key])) {
    http_response_code(404);
    die('What are you trying to do?');
}

$file_path = $allowed_files[$file_key];

if (!file_exists($file_path)) {
    http_response_code(404);
    die('File not found.');
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($file_path) . '"');
header('Content-Length: ' . filesize($file_path));

readfile($file_path);
?>