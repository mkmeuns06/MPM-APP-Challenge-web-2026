<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/categories')]
class CategoryController extends AbstractController
{
    public function __construct(
        private CategoryRepository $categoryRepository,
    ) {}

    /**
     * Lister toutes les catégories
     * URL : http://localhost:8000/api/categories
     */
    #[Route('', name: 'api_categories_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        try {
            $categories = $this->categoryRepository->findAll();

            $categoriesData = [];
            foreach ($categories as $category) {
                $categoriesData[] = [
                    'id' => $category->getId(),
                    'nom' => $category->getNom(),
                    'description' => $category->getDescription(),
                ];
            }

            return $this->json($categoriesData);
            
        } catch (\Exception $e) {
            return $this->json([
                'error' => 'Erreur serveur',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Obtenir une catégorie par ID
     * URL : http://localhost:8000/api/categories/{id}
     */
    #[Route('/{id}', name: 'api_categories_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id): JsonResponse
    {
        try {
            $category = $this->categoryRepository->find($id);

            if (!$category) {
                return $this->json([
                    'error' => 'Catégorie non trouvée'
                ], Response::HTTP_NOT_FOUND);
            }

            return $this->json([
                'id' => $category->getId(),
                'nom' => $category->getNom(),
                'description' => $category->getDescription(),
            ]);
            
        } catch (\Exception $e) {
            return $this->json([
                'error' => 'Erreur serveur',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}