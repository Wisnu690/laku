<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('joblists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('image');
            $table->string('title');
            $table->string('company');
            $table->string('location');
            $table->enum('type', ['Kontrak','Full-time','Part-time','Magang','Freelance' ]);
            $table->enum('category', ['IT & Perangkat Lunak','Desain & Kreatif','Pemasaran','Penjualan','Keuangan & Akuntansi','Administrasi','Layanan Pelanggan','Perhotelan','Pendidikan','Teknik','Kesehatan','Lainnya',])->default('Lainnya');
            $table->text('description');
            $table->enum('status', ['Open','Closed'])->default('Open');
            $table->string('salary')->default('-');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('joblists');
    }
};
