<?php
declare(strict_types=1);

namespace App\Entity;

final class Filiere
{
    private ?int $id;        // Ajout du type ?int
    private string $libelle;  // Ajout du type string

    public function __construct(?int $id, string $libelle)  // Typage des paramètres
    {
        $this->setId($id);
        $this->setLibelle($libelle);
    }

    public function getId(): ?int  // Typage du retour
    {
        return $this->id;
    }

    public function setId(?int $id): void  // Typage du paramètre et retour
    {
        if ($id !== null && $id <= 0) {
            throw new \InvalidArgumentException("Id filière invalide : doit être positif.");
        }
        $this->id = $id;
    }

    public function getLibelle(): string  // Typage du retour
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): void  // Typage du paramètre et retour
    {
        $libelle = trim($libelle);
        if ($libelle === '') {
            throw new \InvalidArgumentException("Libellé obligatoire.");
        }
        $this->libelle = $libelle;
    }
}