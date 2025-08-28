<?php
include '../../config/koneksi.php';

if (isset($_GET['program_id'])) {
    $program_id = intval($_GET['program_id']);

    $result = mysqli_query($koneksi, "
        SELECT g.id, u.nama 
        FROM guru g 
        JOIN users u ON g.user_id = u.id
        WHERE g.program_les_id = $program_id
    ");

    $gurus = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $gurus[] = $row;
    }

    echo json_encode($gurus);
}
