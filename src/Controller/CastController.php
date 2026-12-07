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

class CastController extends AbstractController
{
    #[Route('/show/{id}/cast/add', name: 'cast_add')]
    public function add(Request $request, $id, EntityManagerInterface $em): Response
    {
        $show = $em->getRepository(Show::class)->find($id);

        if (!$show) {
            throw $this->createNotFoundException(
                'No production found for id ' . $id
            );
        }

        $cast = new Cast();
        $cast->setShow($show);

        $form = $this->createForm("App\Form\CastType", $cast);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $imageFile = $form->get('image')->getData();

            if ($imageFile) {
                try {
                    $cast->setImage($this->uploadImage($imageFile, 'cast'));
                } catch (FileException $e) {
                    $this->addFlash('error', 'The image could not be uploaded.');
                }
            }

            $em->persist($cast);
            $em->flush();

            $this->addFlash('notice', 'Cast member added successfully');

            return $this->redirectToRoute('show_details', [
                'id' => $show->getId()
            ]);
        }

        return $this->render('cast/add.html.twig', [
            'f' => $form->createView(),
            'show' => $show,
        ]);
    }

    #[Route('/cast/{id}/edit', name: 'cast_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, $id, EntityManagerInterface $em): Response
    {
        $cast = $em->getRepository(Cast::class)->find($id);

        if (!$cast) {
            throw $this->createNotFoundException(
                'No cast member found for id ' . $id
            );
        }

        $form = $this->createForm("App\Form\CastType", $cast);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $imageFile = $form->get('image')->getData();

            if ($imageFile) {
                $oldImage = $cast->getImage();

                try {
                    $cast->setImage($this->uploadImage($imageFile, 'cast'));
                    $this->deleteImage($oldImage);
                } catch (FileException $e) {
                    $this->addFlash('error', 'The image could not be uploaded.');
                }
            }

            $em->flush();

            $this->addFlash('notice', 'Cast member updated successfully');

            return $this->redirectToRoute('show_details', [
                'id' => $cast->getShow()->getId()
            ]);
        }

        return $this->render('cast/edit.html.twig', [
            'f' => $form->createView(),
            'cast' => $cast,
        ]);
    }

    #[Route('/cast/{id}/remove', name: 'cast_remove', methods: ['POST'])]
    public function remove(Request $request, $id, EntityManagerInterface $em): Response
    {
        $cast = $em->getRepository(Cast::class)->find($id);

        if (!$cast) {
            throw $this->createNotFoundException(
                'No cast member found for id ' . $id
            );
        }

        $showId = $cast->getShow()->getId();

        if ($this->isCsrfTokenValid(
            'delete_cast' . $cast->getId(),
            $request->request->get('_token')
        )) {
            $image = $cast->getImage();

            $em->remove($cast);
            $em->flush();

            $this->deleteImage($image);

            $this->addFlash('notice', 'Cast member deleted successfully');
        } else {
            $this->addFlash('error', 'Invalid security token. Nothing was deleted.');
        }

        return $this->redirectToRoute('show_details', [
            'id' => $showId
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
