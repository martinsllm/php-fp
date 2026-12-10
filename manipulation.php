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

function compareMedals(array $a, array $b, string $medal): int
{
    return $b['medalhas'][$medal] <=> $a['medalhas'][$medal];
}

function sortByMedals(array $a, array $b): int
{
    return compareMedals($a, $b, 'ouro')
    ?: compareMedals($a, $b, 'prata')
    ?: compareMedals($a, $b, 'bronze');
}

$data = array_map('strtoupperCountry', $data);
//$data = array_filter($data, 'checkIfCountryContainsSpace');

echo 'Total de medalhas: ' . array_reduce($data, 'countMedals', 0) . PHP_EOL;

usort($data, 'sortByMedals');

print_r($data);