<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\Venue;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/events')]
#[IsGranted('ROLE_USER')]
class EventController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('', name: 'event_index', methods: ['GET'])]
    public function index(): Response
    {
        $events = $this->entityManager->getRepository(Event::class)->findAll();

        return $this->render('event/index.html.twig', ['events' => $events]);
    }

    #[Route('/new', name: 'event_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $event = new Event();
        $venues = $this->entityManager->getRepository(Venue::class)->findAll();

        if ($request->isMethod('POST')) {
            $event->setTitle($request->request->get('title'));
            $event->setDescription($request->request->get('description'));
            $event->setStartDate(new \DateTime($request->request->get('start_date')));
            $event->setEndDate(new \DateTime($request->request->get('end_date')));
            $event->setPrice((float) $request->request->get('price'));
            $event->setMaxAttendees((int) $request->request->get('max_attendees'));
            $event->setStatus($request->request->get('status') ?? 'scheduled');

            $venue = $this->entityManager->getRepository(Venue::class)->find($request->request->get('venue_id'));
            if ($venue) {
                $event->setVenue($venue);
            }

            $this->entityManager->persist($event);
            $this->entityManager->flush();

            return $this->redirectToRoute('event_index');
        }

        return $this->render('event/form.html.twig', ['event' => $event, 'venues' => $venues, 'isNew' => true]);
    }

    #[Route('/{id}', name: 'event_show', methods: ['GET'])]
    public function show(Event $event): Response
    {
        return $this->render('event/show.html.twig', ['event' => $event]);
    }

    #[Route('/{id}/edit', name: 'event_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Event $event): Response
    {
        $venues = $this->entityManager->getRepository(Venue::class)->findAll();

        if ($request->isMethod('POST')) {
            $event->setTitle($request->request->get('title'));
            $event->setDescription($request->request->get('description'));
            $event->setStartDate(new \DateTime($request->request->get('start_date')));
            $event->setEndDate(new \DateTime($request->request->get('end_date')));
            $event->setPrice((float) $request->request->get('price'));
            $event->setMaxAttendees((int) $request->request->get('max_attendees'));
            $event->setStatus($request->request->get('status') ?? 'scheduled');

            $venue = $this->entityManager->getRepository(Venue::class)->find($request->request->get('venue_id'));
            if ($venue) {
                $event->setVenue($venue);
            }

            $this->entityManager->flush();

            return $this->redirectToRoute('event_show', ['id' => $event->getId()]);
        }

        return $this->render('event/form.html.twig', ['event' => $event, 'venues' => $venues, 'isNew' => false]);
    }

    #[Route('/{id}', name: 'event_delete', methods: ['POST'])]
    public function delete(Request $request, Event $event): Response
    {
        if ($this->isCsrfTokenValid('delete' . $event->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($event);
            $this->entityManager->flush();
        }

        return $this->redirectToRoute('event_index');
    }
}
