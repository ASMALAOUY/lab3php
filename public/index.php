<?php

declare(strict_types=1);

// Autoloader manuel
spl_autoload_register(function ($class) {
    // Convertir le namespace en chemin de fichier
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

use App\Entity\Filiere;
use App\Entity\Etudiant;
use App\Entity\Enseignant;
use App\Service\PrinterService;


$fInfo = new Filiere(1, "Math");

$e1 = new Etudiant(null, "ASMA", "ASMA@TEST.com", $fInfo);
$e2 = new Etudiant(null, "KHALID", "KHALID@TEST.com", $fInfo);

$ens1 = new Enseignant(null, "Dr SIMA", "SIMO@TEST.com", "MMSJDSOU");

$personnes = [$e1, $e2, $ens1];

$printer = new PrinterService();
$printer->printLabels($personnes);

echo PHP_EOL . "Export tableau (TEST) :" . PHP_EOL;
print_r($e1->toArray());
print_r($ens1->toArray());