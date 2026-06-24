<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class LessonController extends AbstractController {
    
    #[Route('/lessons', name: 'lesson_index', methods: ['GET'])]
    public function index(): JsonResponse {
        return new JsonResponse([
            ['id' => 1, 'topic' => 'Вектори в просторі', 'level' => 'НМТ'],
            ['id' => 2, 'topic' => 'Логарифмічні нерівності', 'level' => 'Advanced']
        ]);
    }

    #[Route('/lessons', name: 'lesson_store', methods: ['POST'])]
    public function store(Request $request): JsonResponse {
        $data = json_decode($request->getContent(), true) ?? [];
        return new JsonResponse([
            "message" => "Заняття успішно створено (POST)",
            "data" => $data
        ], 201);
    }

    #[Route('/lessons/{id}', name: 'lesson_update', methods: ['PATCH'])]
    public function update(int $id, Request $request): JsonResponse {
        $data = json_decode($request->getContent(), true) ?? [];
        return new JsonResponse([
            "message" => "Заняття з ID ($id) успішно оновлено (PATCH)",
            "data" => $data
        ]);
    }

    #[Route('/lessons/{id}', name: 'lesson_destroy', methods: ['DELETE'])]
    public function destroy(int $id): JsonResponse {
        return new JsonResponse([
            "message" => "Заняття з ID ($id) успішно скасовано (DELETE)"
        ]);
    }
}