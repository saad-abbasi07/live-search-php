<?php
$conn = new mysqli("localhost", "root", "", "live_search");

if (isset($_POST['query'])) {
    $search = $conn->real_escape_string($_POST['query']);
    $sql = "SELECT * FROM users WHERE name LIKE '%$search%'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo '<ul class="list-group">';
        while ($row = $result->fetch_assoc()) {
            echo '<li class="list-group-item list-item" style="cursor:pointer;">' . htmlspecialchars($row['name']) . '</li>';
        }
        echo '</ul>';
    } else {
        echo '<div class="alert alert-warning">No results found</div>';
    }
}
?>
