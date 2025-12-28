<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_applications_table.php

    public function up()
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('joblist_id')->constrained()->onDelete('cascade');
            
            // --- DATA LAMARAN ---
            $table->string('cv_resume'); // Snapshot CV saat melamar
            $table->text('message')->nullable(); // Pesan singkat untuk HRD (Optional)
            
            // --- STATUS ---
            $table->enum('status', ['pending', 'interview', 'accepted', 'rejected'])->default('pending');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
