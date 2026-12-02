<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('check_steps', function (Blueprint $table) {
            $table->id();
            $table->string('checklist');
            $table->string('step');
            $table->unsignedInteger('step_no')->default(0);
            $table->boolean('checked')->default(false);
            $table->text('hint')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('check_steps');
    }
};
