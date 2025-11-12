<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revenues', static function (Blueprint $table): void {
            $table->id();
            $table->uuid('public_id');
            $table->foreignId('financial_period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('label');
            $table->unsignedInteger('amount');
            $table->string('source_type')->nullable();

            $table->date('date');
            $table->timestamps();

            $table->index(['financial_period_id', 'date']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revenues');
    }
};
