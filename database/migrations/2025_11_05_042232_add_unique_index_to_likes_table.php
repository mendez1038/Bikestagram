<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('likes', function (Blueprint $table) {
            // Evita duplicados (un usuario no puede dar like 2 veces a la misma imagen)
            $table->unique(['users_id', 'image_id']);
        });
    }

    public function down(): void
    {
        Schema::table('likes', function (Blueprint $table) {
            // Revertir el cambio si se hace rollback
            $table->dropUnique(['likes_users_id_image_id_unique']);
        });
    }
};
