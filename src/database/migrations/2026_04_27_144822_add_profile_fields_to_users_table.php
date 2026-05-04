<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'note_color')) {
                $table->string('note_color', 10)->default('#ffffff');
            }
            
            if (!Schema::hasColumn('users', 'font_size')) {
                $table->enum('font_size', ['small', 'medium', 'large'])->default('medium');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar', 'note_color', 'font_size']);
        });
    }
};