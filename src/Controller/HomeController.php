<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Participant;
use App\Form\InscrptionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    #[Route('/', name:'app_home')]
    public function home(Request $request): Response
    {
        $participant = new Participant();
        $form = $this->createForm(InscrptionType::class, $participant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()){
            $this->entityManager->persist($participant);
            $this->entityManager->flush();

            return $this->redirectToRoute('app_participant',[
                'id' => $participant->getId()
            ]);
        }

        return $this->render('default/home.html.twig', [
            'participant' => $participant,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name:'app_participant', methods: ['GET'])]
    public function participant(Participant $participant): Response
    {
        return $this->render('default/participant.html.twig', [
            'participant' => $participant,
        ]);
    }
}
