<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->integer('api_id')->unique();
            $table->string('name');
            $table->string('username');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->json('company')->nullable();
            $table->json('address')->nullable();
            $table->timestamps();

            // Indexes for performance
            $table->index('name');
            $table->index('email');
            $table->index('username');
            $table->index(['name', 'email']);
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};