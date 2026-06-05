<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('couples', function (Blueprint $table) {
            $table->id();
            $table->string('groom_name');
            $table->string('groom_father');
            $table->string('groom_mother');
            $table->string('groom_child_order')->nullable();
            $table->string('groom_photo')->nullable();
            $table->string('bride_name');
            $table->string('bride_father');
            $table->string('bride_mother');
            $table->string('bride_child_order')->nullable();
            $table->string('bride_photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('couples');
    }
};