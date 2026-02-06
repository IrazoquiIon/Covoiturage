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
        Schema::create('trajet_employe', function (Blueprint $table) {
            $table->foreignId('trajet_id')->constrained('trajets'); 
            $table->foreignId('employe_id')->constrained('employes'); 
            $table->dateTime('date_inscription'); 
            $table->primary(['employe_id', 'trajet_id']);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trajet_employe');
    }
};
