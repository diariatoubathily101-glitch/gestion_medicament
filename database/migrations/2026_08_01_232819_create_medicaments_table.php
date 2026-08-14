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
    Schema::create('medicaments', function (Blueprint $table) {
        $table->id();
        $table->string('nom_commercial', 150);
        $table->string('molecule_famille', 150);
        $table->enum('forme', ['Comprimé', 'Sirop', 'Injection']);
        $table->unsignedInteger('quantite_stock')->default(0);
        $table->date('date_peremption');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicaments');
    }
};
