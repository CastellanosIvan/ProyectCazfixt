<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('codigos_otp', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->string('codigo', 255);
            $table->dateTime('expira_en')->index();
            $table->unsignedTinyInteger('intentos')->default(0);
            $table->dateTime('usado_en')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['usuario_id', 'usado_en']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('codigos_otp');
    }
};
