<?php

namespace App\Controller;

use App\Entity\Cast;
use App\Entity\Show;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ShowController extends AbstractController
{

    private const ITEMS_PER_PAGE = 6;

    #[Route('/shows', name: 'show_index')]
    public function index(Request $request, EntityManagerInterface $em): Response
    {
        $repo = $em->getRepository(Show::class);

        $total = $repo->countAll();

        $totalPages = max(1, (int) ceil($total / self::ITEMS_PER_PAGE));

        $page = $request->query->getInt('page', 1);

        $page = min(max(1, $page), $totalPages);

        $shows = $repo->findPage($page, self::ITEMS_PER_PAGE);

        return $this->render('show/index.html.twig', [
            'shows' => $shows,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    #[Route('/show/add', name: 'show_add')]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        $show = new Show();

        $form = $this->createForm("App\Form\ShowType", $show);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $imageFile = $form->get('image')->getData();

            if ($imageFile) {
                try {
                    $show->setImage($this->uploadImage($imageFile, 'show'));
                } catch (FileException $e) {
                    $this->addFlash('error', 'The image could not be uploaded.');
                }
            }

            $em->persist($show);
            $em->flush();

            $this->addFlash('notice', 'Production added successfully');

            return $this->redirectToRoute('show_index');
        }

        return $this->render('show/add.html.twig', [
            'f' => $form->createView(),
        ]);
    }

    #[Route('/show/{id}/edit', name: 'show_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, $id, EntityManagerInterface $em): Response
    {
        $show = $em->getRepository(Show::class)->find($id);

        if (!$show) {
            throw $this->createNotFoundException(
                'No production found for id ' . $id
            );
        }

        $form = $this->createForm("App\Form\ShowType", $show);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $imageFile = $form->get('image')->getData();

            if ($imageFile) {
                $oldImage = $show->getImage();

                try {
                    $show->setImage($this->uploadImage($imageFile, 'show'));
                    $this->deleteImage($oldImage);
                } catch (FileException $e) {
                    $this->addFlash('error', 'The image could not be uploaded.');
                }
            }

            $em->flush();

            $this->addFlash('notice', 'Production updated successfully');

            return $this->redirectToRoute('show_details', [
                'id' => $show->getId()
            ]);
        }

        return $this->render('show/edit.html.twig', [
            'f' => $form->createView(),
            'show' => $show,
        ]);
    }

    #[Route('/show/{id}/remove', name: 'show_remove', methods: ['POST'])]
    public function remove(Request $request, $id, EntityManagerInterface $em): Response
    {
        $show = $em->getRepository(Show::class)->find($id);

        if (!$show) {
            throw $this->createNotFoundException(
                'No production found for id ' . $id
            );
        }

        if ($this->isCsrfTokenValid(
            'delete_show' . $show->getId(),
            $request->request->get('_token')
        )) {

            $files = [$show->getImage()];

            foreach ($show->getCasts() as $cast) {
                $files[] = $cast->getImage();
            }

            $em->remove($show);
            $em->flush();

            foreach ($files as $file) {
                $this->deleteImage($file);
            }

            $this->addFlash('notice', 'Production deleted successfully');

        } else {
            $this->addFlash('error', 'Invalid security token. Nothing was deleted.');
        }

        return $this->redirectToRoute('show_index');
    }

    #[Route('/show/{id}', name: 'show_details')]
    public function show(EntityManagerInterface $em, $id): Response
    {
        $show = $em->getRepository(Show::class)->find($id);

        if (!$show) {
            throw $this->createNotFoundException(
                'No production found for id ' . $id
            );
        }

        $listCasts = $em->getRepository(Cast::class)->findBy([
            'show' => $show
        ]);

        return $this->render('show/show.html.twig', [
            'show' => $show,
            'listCasts' => $listCasts,
        ]);
    }

    private function uploadImage(UploadedFile $file, string $prefix): string
    {
        $newFilename = $prefix . '_' . bin2hex(random_bytes(8)) . '.' . $file->guessExtension();

        $file->move($this->getParameter('images_directory'), $newFilename);

        return $newFilename;
    }

    private function deleteImage(?string $filename): void
    {
        if ($filename) {
            $path = $this->getParameter('images_directory') . '/' . basename($filename);

            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}