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
        Schema::create('campus_employe', function (Blueprint $table) {
            $table->foreignId('employe_id')->constrained('employes'); 
            $table->foreignId('campus_id')->constrained('campuses');
            $table->primary(['employe_id', 'campus_id']);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campus_employe');
    }
};
