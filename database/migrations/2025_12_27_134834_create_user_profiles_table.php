<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_user_profiles_table.php

    public function up()
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // --- DATA PENTING ---
            $table->string('avatar')->nullable(); // Foto Profil (Wajib biar tabel employer ganteng)
            $table->string('phone')->nullable();  // No WA (Penting buat HRD)
            
            // --- MASTER CV ---
            $table->string('cv_path')->nullable(); // File PDF CV Utama
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
