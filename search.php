<?php
$conn = new mysqli("localhost", "root", "", "s68t4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['query'])) {
    $query = $_GET['query'];

    // ค้นหาเฉพาะ title
    $sql = "SELECT id, title, category 
            FROM activities 
            WHERE title LIKE ?
            LIMIT 5";

    $stmt = $conn->prepare($sql);
    $search = "%" . $query . "%";
    $stmt->bind_param("s", $search);
    $stmt->execute();

    $result = $stmt->get_result();

    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
}
?>