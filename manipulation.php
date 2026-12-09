<?php

$data = require 'data.php';

$count = count($data);
echo 'Total de países: ' . $count . PHP_EOL;

function strtoupperCountry(array $country): string
{
    return mb_strtoupper($country['pais']);
}

$data = array_map('strtoupperCountry', $data);

print_r($data);