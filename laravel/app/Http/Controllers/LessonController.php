<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class LessonController extends Controller {
    public function index() {
        return response()->json([
            ['id' => 1, 'topic' => 'Вектори в просторі', 'level' => 'НМТ', 'date' => '2026-06-20'],
            ['id' => 2, 'topic' => 'Логарифмічні нерівності', 'level' => 'Advanced', 'date' => '2026-06-22']
        ]);
    }

    public function store(Request $request) {
        return response()->json([
            "message" => "Заняття успішно створено (POST)",
            "data" => $request->all()
        ], 201);
    }

    public function update(Request $request, $id) {
        return response()->json([
            "message" => "Заняття з ID ($id) успішно оновлено (PATCH)",
            "data" => $request->all()
        ], 200);
    }

    public function destroy($id) {
        return response()->json([
            "message" => "Заняття з ID ($id) успішно скасовано (DELETE)"
        ]);
    }
}