<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peserta Bebras Challenge 2025</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Daftar Peserta Bebras Challenge 2025</h1>

<div class="school-list">
<?php
$json_file = __DIR__ . '/app/data_sekolah.json';

if (!file_exists($json_file)) {
    die("File JSON tidak ditemukan: $json_file");
}

$json_data = file_get_contents($json_file);
$data = json_decode($json_data, true);

if (!is_array($data)) {
    die("Format JSON tidak valid.");
}

$grouped_data = [];

foreach ($data as $item) {
    $school = $item['sekolah'];

    if (!isset($grouped_data[$school])) {
        $grouped_data[$school] = [
            "pdf_file" => $item["pdf_file"],
            "pendamping" => []
        ];
    }

    foreach ($item["pendamping"] as $i => $namaPendamping) {
        $grouped_data[$school]["pendamping"][] = [
            "name" => $namaPendamping,
            "code" => $item["verification_codes"][$i]
        ];
    }
}

ksort($grouped_data);

foreach ($grouped_data as $school => $info) {
    echo "<div class='school-item'>";
    echo "<h3>" . htmlspecialchars($school) . "</h3>";
    echo "<ul class='pendamping-list'>";

    foreach ($info["pendamping"] as $p) {

        $pendampingName = htmlspecialchars($p["name"]);
        $code = htmlspecialchars($p["code"]);
        $pdfFile = htmlspecialchars($info["pdf_file"]);

        echo "
        <li>
            <strong>Pendamping:</strong> $pendampingName
            <button class='download-btn'
                data-pdf='$pdfFile'
                data-code='$code'
                data-name='$pendampingName'
                onclick='openModal(this)'>
                Download PDF
            </button>
        </li>";
    }

    echo "</ul>";
    echo "</div>";
}
?>
</div>

<!-- MODAL -->
<div id="myModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>

        <h3>Verifikasi Unduhan</h3>
        <p id="modal-pendamping-name"></p>

        <p>Masukkan 4 digit terakhir nomor telepon pendamping:</p>

        <form id="verificationForm">
            <input type="hidden" id="pdfFileInput" name="pdf">
            <input type="hidden" id="expectedCodeInput" name="expected_code">

            <input type="text" id="verificationCode" maxlength="4" required placeholder="XXXX">

            <div id="errorMessage" class="error-message"></div>

            <button type="submit">Verifikasi & Unduh</button>
        </form>
    </div>
</div>

<script>
const modal = document.getElementById("myModal");

function openModal(btn) {
    const pdf = btn.getAttribute("data-pdf");
    const code = btn.getAttribute("data-code");
    const name = btn.getAttribute("data-name");

    document.getElementById("pdfFileInput").value = pdf;
    document.getElementById("expectedCodeInput").value = code;

    document.getElementById("modal-pendamping-name").textContent =
        "Pendamping: " + name;

    document.getElementById("verificationCode").value = "";
    document.getElementById("errorMessage").textContent = "";

    modal.style.display = "block";
}

function closeModal() { modal.style.display = "none"; }

window.onclick = e => { if (e.target === modal) closeModal(); };

document.getElementById("verificationForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const inputCode = document.getElementById("verificationCode").value.trim();
    const expectedCode = document.getElementById("expectedCodeInput").value;
    const pdfFile = document.getElementById("pdfFileInput").value;

    if (inputCode !== expectedCode) {
        document.getElementById("errorMessage").textContent = "Kode verifikasi salah.";
        return;
    }

    const f = document.createElement("form");
    f.method = "POST";
    f.action = "app/download.php";

    f.innerHTML = `
        <input type="hidden" name="pdf" value="${pdfFile}">
        <input type="hidden" name="code_input" value="${inputCode}">
    `;

    document.body.appendChild(f);
    f.submit();
});
</script>

</body>
</html>
