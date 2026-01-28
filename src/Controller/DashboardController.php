<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ParticipantRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    public function __construct(private ParticipantRepository $participantRepository)
    {
    }

    #[Route('/dashboard')]
    public function index(): Response
    {
        $liste = $this->participantRepository->findAll();

        return $this->render('dashboard/index.html.twig', [
            'participants' => $liste
        ]);
    }
}
