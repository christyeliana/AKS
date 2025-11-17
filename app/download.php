<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Invalid request method.");
}

if (!isset($_POST['pdf'], $_POST['code_input'])) {
    http_response_code(400);
    exit("Missing parameters.");
}

$requested_pdf = basename($_POST['pdf']);
$input_code = trim($_POST['code_input']);

$data_file = __DIR__ . "/data_sekolah.json";

if (!file_exists($data_file)) {
    http_response_code(500);
    exit("Data file not found.");
}

$data = json_decode(file_get_contents($data_file), true);

if (!is_array($data)) {
    http_response_code(500);
    exit("Invalid data file.");
}

$valid = false;

foreach ($data as $item) {
    if ($item["pdf_file"] === $requested_pdf) {
        if (in_array($input_code, $item["verification_codes"])) {
            $valid = true;
            break;
        }
    }
}

if (!$valid) {
    http_response_code(403);
    exit("Kode verifikasi salah.");
}

$pdf_path = __DIR__ . "/pdf_files/" . $requested_pdf;

if (!file_exists($pdf_path)) {
    http_response_code(404);
    exit("File PDF tidak ditemukan.");
}

header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=\"$requested_pdf\"");
header("Content-Length: " . filesize($pdf_path));

readfile($pdf_path);
exit;
