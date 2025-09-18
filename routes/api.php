<?php

use Illuminate\Support\Facades\Route;
use App\Models\Group;

Route::get('/groups/{id}', function ($id) {
    $group = Group::with('teacher')->find($id);

    if (!$group) {
        return response()->json(['message' => 'Kelompok tidak ditemukan'], 404);
    }

    return response()->json([
        'id' => $group->id,
        'name' => $group->name,
        'teacher' => $group->teacher ? [
            'id' => $group->teacher->id,
            'name' => $group->teacher->name,
        ] : null,
    ]);
});
