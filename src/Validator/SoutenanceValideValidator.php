<?php
namespace App\Validator;

use App\Entity\Soutenance;
use App\Repository\SoutenanceRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

final class SoutenanceValideValidator extends ConstraintValidator
{
    public function __construct(private SoutenanceRepository $soutenanceRepository)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        /** @var SoutenanceValide $constraint */
        if (!$value instanceof Soutenance) {
            return;
        }

        $date = $value->getDate();
        $heure = $value->getHeure();

        if (null === $date || null === $heure) {
            return;
        }

        $candidats = $this->soutenanceRepository->createQueryBuilder('s')
            ->where('s.date = :date')
            ->andWhere('s.heure = :heure')
            ->setParameter('date', $date)
            ->setParameter('heure', $heure)
            ->getQuery()
            ->getResult();

        foreach ($candidats as $autre) {
            /** @var Soutenance $autre */
            if ($autre->getId() === $value->getId()) {
                continue;
            }

            if ($autre->getSalle() && $value->getSalle() && $autre->getSalle()->getId() === $value->getSalle()->getId()) {
                $this->context->buildViolation($constraint->messageSalle)
                    ->atPath('salle')
                    ->addViolation();
            }

            $enseignantsAutre = [
                'president' => $autre->getPresident(),
                'rapporteur' => $autre->getRapporteur(),
                'examinateur' => $autre->getExaminateur(),
            ];

            $enseignantsValue = [
                'president' => $value->getPresident(),
                'rapporteur' => $value->getRapporteur(),
                'examinateur' => $value->getExaminateur(),
            ];

            foreach ($enseignantsValue as $roleValue => $enseignantValue) {
                if (null === $enseignantValue) {
                    continue;
                }
                foreach ($enseignantsAutre as $enseignantAutre) {
                    if (null !== $enseignantAutre && $enseignantAutre->getId() === $enseignantValue->getId()) {
                        $this->context->buildViolation($constraint->messageEnseignant)
                            ->setParameter('{{ role }}', $roleValue)
                            ->atPath($roleValue)
                            ->addViolation();
                    }
                }
            }
        }

        // Verification : un etudiant ne possede qu'une seule soutenance
        if ($value->getEtudiant()) {
            $autreSoutenanceEtudiant = $this->soutenanceRepository->createQueryBuilder('s')
                ->where('s.etudiant = :etudiant')
                ->setParameter('etudiant', $value->getEtudiant())
                ->getQuery()
                ->getResult();

            foreach ($autreSoutenanceEtudiant as $autre) {
                /** @var Soutenance $autre */
                if ($autre->getId() !== $value->getId()) {
                    $this->context->buildViolation($constraint->messageEtudiant)
                        ->atPath('etudiant')
                        ->addViolation();
                    break;
                }
            }
        }
    }
}