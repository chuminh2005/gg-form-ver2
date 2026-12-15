<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topics', function (Blueprint $table) {
            $table->increments('id_topic');
            $table->string('name', 150)->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();

            $table->foreign('created_by', 'fk_topics_created_by')
                ->references('id_user')->on('users')->nullOnDelete();
        });

        Schema::create('difficulty_levels', function (Blueprint $table) {
            $table->increments('id_difficult');
            $table->string('name', 100)->unique();
            $table->unsignedInteger('level_rank');
            $table->text('description')->nullable();
        });

        Schema::create('quiz_types', function (Blueprint $table) {
            $table->increments('id_quiz_type');
            $table->string('code', 30)->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_types');
        Schema::dropIfExists('difficulty_levels');
        Schema::dropIfExists('topics');
    }
};
