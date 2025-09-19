<?php

use DeepCopy\Filter\Doctrine\DoctrineProxyFilter;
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
        schema::create('user', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string( 'npm');
        $table->string( 'kelas-id')->constrained;
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
