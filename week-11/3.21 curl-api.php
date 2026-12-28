<?php

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://jsonplaceholder.typicode.com/todos/1',
    CURLOPT_RETURNTRANSFER => true,
]);

$response = curl_exec($curl);

if ($response === false) {
    echo curl_error($curl);
    exit;
}

$data = json_decode($response, true);

echo 'Title: ' . $data['title'] . PHP_EOL;
echo 'Completed: ' . ($data['completed'] ? 'Yes' : 'No') . PHP_EOL;
