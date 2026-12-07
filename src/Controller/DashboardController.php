<?php

namespace App\Controller;

use App\Entity\Cast;
use App\Entity\Show;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(): Response
    {
        return $this->redirectToRoute('dashboard');
    }

    #[Route('/dashboard', name: 'dashboard')]
    public function index(EntityManagerInterface $em): Response
    {
        $showRepo = $em->getRepository(Show::class);
        $castRepo = $em->getRepository(Cast::class);

        $types = [
            'Movie',
            'Short Movie',
            'Series',
            'Limited Series',
            'Microseries'
        ];

        $countByType = [];

        foreach ($types as $type) {
            $countByType[$type] = $showRepo->count([
                'type' => $type
            ]);
        }

        $latestShows = $showRepo->findBy(
            [],
            ['appearedAt' => 'DESC'],
            5
        );

        return $this->render('dashboard/index.html.twig', [
            'totalShows' => $showRepo->count([]),
            'totalCasts' => $castRepo->count([]),
            'countByType' => $countByType,
            'latestShows' => $latestShows,
        ]);
    }
}
