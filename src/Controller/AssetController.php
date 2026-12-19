<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Asset;
use App\Enum\AssetStatus;
use App\Form\AssetType;
use App\Repository\AssetRepository;
use App\Service\QrCodeService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[Route('/assets')]
final class AssetController extends AbstractController
{
    #[Route('', name: 'app_asset_index', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        AssetRepository $repository,
        EntityManagerInterface $entityManager,
        QrCodeService $qrCodeService,
    ): Response {
        $newAsset = new Asset();
        $form = $this->createForm(AssetType::class, $newAsset);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($newAsset);
            $entityManager->flush();

            $this->addFlash('success', sprintf('Équipement %s ajouté au parc.', $newAsset->getCode()));

            return $this->redirectToRoute('app_asset_index');
        }

        $search = trim((string) $request->query->get('q', ''));
        $statusParam = (string) $request->query->get('status', '');
        $statusFilter = $statusParam !== '' ? AssetStatus::tryFrom($statusParam) : null;

        $assets = $repository->search($search, $statusFilter);
        $summary = $repository->getSummaryCounts();

        $qrCodes = [];
        foreach ($assets as $asset) {
            if ($asset->getId() === null) {
                continue;
            }
            $payload = $this->generateUrl(
                'app_asset_show',
                ['id' => $asset->getId()],
                UrlGeneratorInterface::ABSOLUTE_URL,
            );
            $qrCodes[$asset->getId()] = $qrCodeService->generatePngDataUri($payload, 140);
        }

        return $this->render('asset/index.html.twig', [
            'assets' => $assets,
            'summary' => $summary,
            'form' => $form,
            'qrCodes' => $qrCodes,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'statuses' => AssetStatus::cases(),
        ]);
    }

    #[Route('/{id}', name: 'app_asset_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Asset $asset, QrCodeService $qrCodeService): Response
    {
        $payload = $this->generateUrl(
            'app_asset_show',
            ['id' => $asset->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );

        return $this->render('asset/show.html.twig', [
            'asset' => $asset,
            'qrDataUri' => $qrCodeService->generatePngDataUri($payload, 280),
            'statuses' => AssetStatus::cases(),
        ]);
    }

    #[Route('/{id}/status', name: 'app_asset_status', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function updateStatus(
        Asset $asset,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $token = (string) $request->request->get('_token', '');
        if (!$this->isCsrfTokenValid('status_asset_' . $asset->getId(), $token)) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $nextStatus = AssetStatus::tryFrom((string) $request->request->get('status', ''));
        if ($nextStatus === null) {
            $this->addFlash('error', 'Statut invalide.');

            return $this->redirectToRoute('app_asset_index');
        }

        $asset->setStatus($nextStatus);
        $entityManager->flush();

        $this->addFlash('success', sprintf('Statut de %s mis à jour : %s.', $asset->getCode(), $nextStatus->label()));

        return $this->redirectToRoute('app_asset_show', ['id' => $asset->getId()]);
    }

    #[Route('/{id}/qr.png', name: 'app_asset_qr_download', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function downloadQr(Asset $asset, QrCodeService $qrCodeService): Response
    {
        $payload = $this->generateUrl(
            'app_asset_show',
            ['id' => $asset->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );

        return new Response(
            $qrCodeService->generatePngBinary($payload, 360),
            Response::HTTP_OK,
            [
                'Content-Type' => 'image/png',
                'Content-Disposition' => sprintf('attachment; filename="qr-%s.png"', $asset->getCode()),
            ],
        );
    }

    #[Route('/{id}/delete', name: 'app_asset_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(
        Asset $asset,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $token = (string) $request->request->get('_token', '');
        if (!$this->isCsrfTokenValid('delete_asset_' . $asset->getId(), $token)) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $code = $asset->getCode();
        $entityManager->remove($asset);
        $entityManager->flush();

        $this->addFlash('success', sprintf('Équipement %s supprimé.', $code));

        return $this->redirectToRoute('app_asset_index');
    }
}