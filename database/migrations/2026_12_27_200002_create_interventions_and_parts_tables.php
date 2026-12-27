<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interventions', function (Blueprint $table): void {
            $table->id();
            // vehicles is owned by Mounib's part; its FK can be added when that migration lands.
            $table->unsignedBigInteger('vehicle_id')->index();
            $table->foreignId('garage_id')->constrained()->restrictOnDelete();
            $table->foreignId('type_id')->constrained('intervention_types')->restrictOnDelete();
            $table->date('date_intervention');
            $table->unsignedInteger('km');
            $table->decimal('cout', 12, 2)->default(0);
            $table->text('description')->nullable();
            $table->string('statut', 30)->default('terminee');
            $table->boolean('km_anomaly')->default(false)->index();
            $table->string('facture_path')->nullable();
            $table->foreignId('corrected_intervention_id')->nullable()->constrained('interventions')->nullOnDelete();
            $table->timestamp('date_saisie')->useCurrent();
            $table->timestamps();
        });

        Schema::create('parts', function (Blueprint $table): void {
            $table->id();
            $table->string('nom')->unique();
            $table->string('reference')->nullable()->unique();
            $table->decimal('prix_reference', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('intervention_part', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('intervention_id')->constrained()->cascadeOnDelete();
            $table->foreignId('part_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantite')->default(1);
            $table->decimal('prix', 12, 2);
            $table->timestamps();
            $table->unique(['intervention_id', 'part_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intervention_part');
        Schema::dropIfExists('parts');
        Schema::dropIfExists('interventions');
    }
};
