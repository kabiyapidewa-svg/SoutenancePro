<?php
namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class SoutenanceValide extends Constraint
{
    public string $messageEtudiant = 'Cet etudiant possede deja une soutenance programmee.';
    public string $messageSalle = 'Cette salle est deja reservee pour une autre soutenance a la meme date et heure.';
    public string $messageEnseignant = 'Cet enseignant ({{ role }}) participe deja a un autre jury a la meme date et heure.';

    public function getTargets(): string|array
    {
        return self::CLASS_CONSTRAINT;
    }
}