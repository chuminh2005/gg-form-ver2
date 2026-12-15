<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_bank_entries', function (Blueprint $table) {
            $table->bigIncrements('id_quiz_bank');
            $table->string('name', 255);
            $table->unsignedInteger('id_topic');
            $table->unsignedBigInteger('current_version_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamp('created_at')->nullable();

            $table->foreign('id_topic', 'fk_qbank_topic')
                ->references('id_topic')->on('topics');
            $table->foreign('created_by', 'fk_qbank_created_by')
                ->references('id_user')->on('users');
        });

        Schema::create('quiz_versions', function (Blueprint $table) {
            $table->bigIncrements('id_quiz_version');
            $table->unsignedBigInteger('id_quiz_bank');
            $table->unsignedInteger('version_number');
            $table->unsignedInteger('id_quiz_type');
            $table->unsignedInteger('id_difficult');
            $table->unsignedInteger('id_topic');
            $table->string('title', 255)->nullable();
            $table->text('question_text');
            $table->string('media_url', 500)->nullable();
            $table->boolean('default_required')->default(false);
            $table->boolean('allow_multiple')->default(false);
            $table->unsignedBigInteger('updated_by');
            $table->timestamp('created_at')->nullable();

            $table->unique(['id_quiz_bank', 'version_number'], 'uq_qver_bank_ver');
            $table->index(['id_topic', 'id_difficult'], 'idx_qver_topic_diff');

            $table->foreign('id_quiz_bank', 'fk_qver_bank')
                ->references('id_quiz_bank')->on('quiz_bank_entries')->cascadeOnDelete();
            $table->foreign('id_quiz_type', 'fk_qver_type')
                ->references('id_quiz_type')->on('quiz_types');
            $table->foreign('id_difficult', 'fk_qver_difficult')
                ->references('id_difficult')->on('difficulty_levels');
            $table->foreign('id_topic', 'fk_qver_topic')
                ->references('id_topic')->on('topics');
            $table->foreign('updated_by', 'fk_qver_updated_by')
                ->references('id_user')->on('users');
        });

        Schema::table('quiz_bank_entries', function (Blueprint $table) {
            $table->foreign('current_version_id', 'fk_qbank_current_ver')
                ->references('id_quiz_version')->on('quiz_versions')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('quiz_bank_entries', function (Blueprint $table) {
            $table->dropForeign('fk_qbank_current_ver');
        });
        Schema::dropIfExists('quiz_versions');
        Schema::dropIfExists('quiz_bank_entries');
    }
};
