<?php

require_once 'vendor/autoload.php';
$data = require 'data.php';

function strtoupperCountry(array $country): array
{
    $country['pais'] = mb_strtoupper($country['pais']);
    return $country;
}

$checkIfCountryContainsSpace = fn($country) => str_contains($country['pais'], ' ');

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

$countryNameUppercase = fn($dados) => array_map('strtoupperCountry', $dados);
$filterCountryWithSpace = fn($dados) => array_filter($dados, $checkIfCountryContainsSpace);

$sortCountries = function(array $dados): array
{
    usort($dados, 'sortByMedals');
    return $dados;
};

$pipeline = \igorw\pipeline($countryNameUppercase, $filterCountryWithSpace, $sortCountries);
$data = $data->map($pipeline);

$totalMedals = fn($dados) => array_reduce($dados, 'countMedals', 0);

echo 'Total de medalhas: ' . $data->map($totalMedals)->getOrElse(0) . PHP_EOL;

print_r($data->getOrElse([]));