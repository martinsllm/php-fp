<?php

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

function pipe(callable ...$functions): callable
{
    return fn (mixed $value) => array_reduce(
        $functions, 
        fn($accumulator, callable $currentFunction) => $currentFunction($accumulator), 
        $value
    );
}

$pipeline = pipe($countryNameUppercase, $filterCountryWithSpace);
$data = $pipeline($data);

$totalMedals = fn($dados) => array_reduce($dados, 'countMedals', 0);

echo 'Total de medalhas: ' . $totalMedals($data) . PHP_EOL;

usort($data, 'sortByMedals');

print_r($data);