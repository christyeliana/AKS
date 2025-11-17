window.location.href = "../app/download.php?id=" + id;
function downloadPDF(schoolName, pendampingName) {
    window.location.href = `download.php?school_name=${encodeURIComponent(schoolName)}&pendamping_name=${encodeURIComponent(pendampingName)}`;
}
