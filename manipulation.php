<?php

$data = require 'data.php';

$count = count($data);
echo 'Total de países: ' . $count . PHP_EOL;

function strtoupperCountry(array $country): array
{
    $country['pais'] = mb_strtoupper($country['pais']);
    return $country;
}

function checkIfCountryContainsSpace(array $country): bool
{
    return str_contains($country['pais'], ' ');
}

$data = array_map('strtoupperCountry', $data);
$data = array_filter($data, 'checkIfCountryContainsSpace');

print_r($data);
