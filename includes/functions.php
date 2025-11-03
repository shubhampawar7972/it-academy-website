<?php
function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function print_meta($title, $description, $keywords) {
    echo "<title>$title</title>\n";
    echo "<meta name='description' content='$description'>\n";
    echo "<meta name='keywords' content='$keywords'>\n";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1'>\n";
}
?>
