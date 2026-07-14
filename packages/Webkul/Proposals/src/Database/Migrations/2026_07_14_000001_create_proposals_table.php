<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proposals', function (Blueprint $table) {
            $table->increments('id');
            $table->string('subject');
            $table->text('description')->nullable();
            $table->string('status')->default('draft');
            $table->decimal('total_amount', 12, 4)->default(0);
            $table->datetime('expired_at')->nullable();
            $table->integer('lead_id')->unsigned()->nullable();
            $table->integer('person_id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->json('content')->nullable();
            $table->string('template')->default('default');
            $table->timestamps();

            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('set null');
            $table->foreign('person_id')->references('id')->on('persons')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
