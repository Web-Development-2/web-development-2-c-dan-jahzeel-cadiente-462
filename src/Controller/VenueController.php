<?php

namespace App\Controller;

use App\Entity\Venue;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/venues')]
#[IsGranted('ROLE_USER')]
class VenueController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('', name: 'venue_index', methods: ['GET'])]
    public function index(): Response
    {
        $venues = $this->entityManager->getRepository(Venue::class)->findAll();

        return $this->render('venue/index.html.twig', ['venues' => $venues]);
    }

    #[Route('/new', name: 'venue_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $venue = new Venue();

        if ($request->isMethod('POST')) {
            $venue->setName($request->request->get('name'));
            $venue->setAddress($request->request->get('address'));
            $venue->setCapacity((int) $request->request->get('capacity'));

            $this->entityManager->persist($venue);
            $this->entityManager->flush();

            return $this->redirectToRoute('venue_index');
        }

        return $this->render('venue/form.html.twig', ['venue' => $venue, 'isNew' => true]);
    }

    #[Route('/{id}', name: 'venue_show', methods: ['GET'])]
    public function show(Venue $venue): Response
    {
        return $this->render('venue/show.html.twig', ['venue' => $venue]);
    }

    #[Route('/{id}/edit', name: 'venue_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Venue $venue): Response
    {
        if ($request->isMethod('POST')) {
            $venue->setName($request->request->get('name'));
            $venue->setAddress($request->request->get('address'));
            $venue->setCapacity((int) $request->request->get('capacity'));

            $this->entityManager->flush();

            return $this->redirectToRoute('venue_show', ['id' => $venue->getId()]);
        }

        return $this->render('venue/form.html.twig', ['venue' => $venue, 'isNew' => false]);
    }

    #[Route('/{id}', name: 'venue_delete', methods: ['POST'])]
    public function delete(Request $request, Venue $venue): Response
    {
        if ($this->isCsrfTokenValid('delete' . $venue->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($venue);
            $this->entityManager->flush();
        }

        return $this->redirectToRoute('venue_index');
    }
}
