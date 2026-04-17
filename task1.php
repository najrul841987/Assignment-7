<?php

$users = [" rAHim@gmail.com ", " kArim@outlook.com ", " sUmi@yahoo.com "];

foreach ($users as $user) {
    // Trim extra spaces
    $trimUser = trim($user);

    // Split the string into Name/Username and Domain
    $parts = explode('@', $trimUser);
    
    $name = $parts[0];   
    $domain = $parts[1]; 

    // Format Name to Title Case
    $formattedName = ucfirst(strtolower($name));

    // Print formatted output
    echo "Name: " . $formattedName . ", Domain: " . $domain . "<br>";
}

?>