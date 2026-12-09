<?php

$data = require 'data.php';

function strtoupperCountry(array $country): array
{
    $country['pais'] = mb_strtoupper($country['pais']);
    return $country;
}

function checkIfCountryContainsSpace(array $country): bool
{
    return str_contains($country['pais'], ' ');
}

function countMedals(int $count, array $country): int 
{
    return $count + array_sum($country['medalhas']);
}

$data = array_map('strtoupperCountry', $data);
$data = array_filter($data, 'checkIfCountryContainsSpace');

print_r($data);

echo 'Total de medalhas: ' . array_reduce($data, 'countMedals', 0) . PHP_EOL;
