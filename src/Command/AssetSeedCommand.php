<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Asset;
use App\Enum\AssetStatus;
use App\Repository\AssetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:asset:seed',
    description: 'Injecte un jeu d\'équipements de démonstration dans AssetCare (idempotent).'
)]
final class AssetSeedCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly AssetRepository $assetRepository,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $samples = [
            ['INV-SRV-001', 'Serveur Rack Dell PowerEdge R750', 'Infrastructure', 'Salle Serveur A', AssetStatus::IN_SERVICE, 'Hyperviseur principal VM'],
            ['INV-MED-014', 'Échographe Portable Mindray TE7', 'Médical', 'Urgences - Box 2', AssetStatus::MAINTENANCE, 'Calibration sonde prévue'],
            ['INV-LAP-042', 'MacBook Pro 16" M4 Max', 'Informatique', 'Bureau Dev - 3e étage', AssetStatus::IN_SERVICE, 'Poste développeur senior'],
            ['INV-NET-008', 'Switch Cœur Cisco Catalyst 9300', 'Réseau', 'Baie B - Sous-sol', AssetStatus::IN_SERVICE, 'VLAN 10 & 20'],
            ['INV-PRT-003', 'Imprimante Thermique Zebra ZD421', 'Logistique', 'Quai de réception', AssetStatus::RETIRED, 'Remplacée par modèle 2026'],
        ];

        $created = 0;
        foreach ($samples as [$code, $name, $category, $location, $status, $notes]) {
            if ($this->assetRepository->findOneBy(['code' => $code]) !== null) {
                continue;
            }

            $asset = (new Asset())
                ->setCode($code)
                ->setName($name)
                ->setCategory($category)
                ->setLocation($location)
                ->setStatus($status)
                ->setNotes($notes);

            $this->entityManager->persist($asset);
            $created++;
        }

        $this->entityManager->flush();

        $io->success(sprintf('%d équipement(s) ajouté(s) au parc AssetCare.', $created));

        return Command::SUCCESS;
    }
}