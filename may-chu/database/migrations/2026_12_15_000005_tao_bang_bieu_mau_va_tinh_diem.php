<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_bank_entries', function (Blueprint $table) {
            $table->bigIncrements('id_form_bank');
            $table->string('name', 255);
            $table->unsignedInteger('id_topic')->nullable();
            $table->unsignedBigInteger('current_version_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamp('created_at')->nullable();

            $table->foreign('id_topic', 'fk_fbank_topic')
                ->references('id_topic')->on('topics')->nullOnDelete();
            $table->foreign('created_by', 'fk_fbank_created_by')
                ->references('id_user')->on('users');
        });

        Schema::create('form_versions', function (Blueprint $table) {
            $table->bigIncrements('id_form_version');
            $table->unsignedBigInteger('id_form_bank');
            $table->unsignedInteger('version_number');
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->enum('form_type', ['survey', 'quiz', 'exam_matrix'])->default('survey');
            $table->boolean('is_scored')->default(false);
            $table->boolean('is_published')->default(false);
            $table->boolean('allow_anonymous')->default(false);
            $table->unsignedInteger('time_limit_min')->nullable();
            $table->unsignedInteger('max_attempts')->nullable();
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('shuffle_options')->default(false);
            $table->enum('show_result_mode', ['immediate', 'close', 'manual'])->default('immediate');
            $table->timestamp('open_at')->nullable();
            $table->timestamp('close_at')->nullable();
            $table->unsignedBigInteger('updated_by');
            $table->timestamp('created_at')->nullable();

            $table->unique(['id_form_bank', 'version_number'], 'uq_fver_bank_ver');
            $table->foreign('id_form_bank', 'fk_fver_bank')
                ->references('id_form_bank')->on('form_bank_entries')->cascadeOnDelete();
            $table->foreign('updated_by', 'fk_fver_updated_by')
                ->references('id_user')->on('users');
        });

        Schema::table('form_bank_entries', function (Blueprint $table) {
            $table->foreign('current_version_id', 'fk_fbank_current_ver')
                ->references('id_form_version')->on('form_versions')->nullOnDelete();
        });

        Schema::create('form_shared', function (Blueprint $table) {
            $table->bigIncrements('id_share');
            $table->unsignedBigInteger('id_form_bank');
            $table->unsignedBigInteger('id_user');
            $table->unsignedInteger('id_permission');
            $table->enum('status_share', ['pending', 'active', 'revoked'])->default('pending');
            $table->timestamp('shared_at')->nullable();
            $table->unsignedBigInteger('shared_by');

            $table->unique(['id_form_bank', 'id_user'], 'uq_fshared_bank_user');
            $table->foreign('id_form_bank', 'fk_fshared_bank')
                ->references('id_form_bank')->on('form_bank_entries')->cascadeOnDelete();
            $table->foreign('id_user', 'fk_fshared_user')
                ->references('id_user')->on('users')->cascadeOnDelete();
            $table->foreign('id_permission', 'fk_fshared_perm')
                ->references('id_permission')->on('permissions');
            $table->foreign('shared_by', 'fk_fshared_by')
                ->references('id_user')->on('users');
        });

        Schema::create('form_sections', function (Blueprint $table) {
            $table->bigIncrements('id_section');
            $table->unsignedBigInteger('id_form_version');
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->unsignedInteger('order_index')->default(0);

            $table->foreign('id_form_version', 'fk_fsec_fver')
                ->references('id_form_version')->on('form_versions')->cascadeOnDelete();
        });

        Schema::table('option_choices', function (Blueprint $table) {
            $table->foreign('next_section_id', 'fk_opt_choice_next_sec')
                ->references('id_section')->on('form_sections')->nullOnDelete();
        });

        Schema::create('form_quizzes', function (Blueprint $table) {
            $table->bigIncrements('id_form_quiz');
            $table->unsignedBigInteger('id_form_version');
            $table->unsignedBigInteger('id_section')->nullable();
            $table->unsignedBigInteger('id_quiz_version');
            $table->unsignedInteger('order_index')->default(0);
            $table->boolean('is_required')->default(false);
            $table->decimal('points_override', 6, 2)->nullable();

            $table->unique(['id_form_version', 'id_quiz_version'], 'uq_fquiz_fver_qver');
            $table->foreign('id_form_version', 'fk_fquiz_fver')
                ->references('id_form_version')->on('form_versions')->cascadeOnDelete();
            $table->foreign('id_section', 'fk_fquiz_sec')
                ->references('id_section')->on('form_sections')->nullOnDelete();
            $table->foreign('id_quiz_version', 'fk_fquiz_qver')
                ->references('id_quiz_version')->on('quiz_versions');
        });

        Schema::create('topic_difficult_proportion', function (Blueprint $table) {
            $table->bigIncrements('id_proportion');
            $table->unsignedBigInteger('id_form_version');
            $table->unsignedInteger('id_topic');
            $table->unsignedInteger('id_difficult');
            $table->decimal('proportion_pct', 5, 2)->nullable();
            $table->unsignedInteger('question_count')->nullable();

            $table->unique(['id_form_version', 'id_topic', 'id_difficult'], 'uq_tdp_fver_topic_diff');
            $table->foreign('id_form_version', 'fk_tdp_fver')
                ->references('id_form_version')->on('form_versions')->cascadeOnDelete();
            $table->foreign('id_topic', 'fk_tdp_topic')
                ->references('id_topic')->on('topics');
            $table->foreign('id_difficult', 'fk_tdp_diff')
                ->references('id_difficult')->on('difficulty_levels');
        });

        Schema::create('form_scoring_config', function (Blueprint $table) {
            $table->bigIncrements('id_scoring_config');
            $table->unsignedBigInteger('id_form_version')->unique('uq_fscore_fver');
            $table->enum('score_mode', ['absolute', 'relative'])->default('absolute');
            $table->decimal('total_max_score', 8, 2)->default(10.00);
            $table->decimal('pass_score', 8, 2)->nullable();
            $table->text('description')->nullable();

            $table->foreign('id_form_version', 'fk_fscore_fver')
                ->references('id_form_version')->on('form_versions')->cascadeOnDelete();
        });

        Schema::create('difficult_point_mapping', function (Blueprint $table) {
            $table->bigIncrements('id_mapping');
            $table->unsignedBigInteger('id_scoring_config');
            $table->unsignedInteger('id_difficult');
            $table->decimal('weight', 6, 2)->default(1.00);
            $table->enum('calc_mode', ['fixed_point', 'weighted_ratio'])->default('fixed_point');
            $table->text('description')->nullable();

            $table->unique(['id_scoring_config', 'id_difficult'], 'uq_dpm_cfg_diff');
            $table->foreign('id_scoring_config', 'fk_dpm_cfg')
                ->references('id_scoring_config')->on('form_scoring_config')->cascadeOnDelete();
            $table->foreign('id_difficult', 'fk_dpm_diff')
                ->references('id_difficult')->on('difficulty_levels');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('difficult_point_mapping');
        Schema::dropIfExists('form_scoring_config');
        Schema::dropIfExists('topic_difficult_proportion');
        Schema::dropIfExists('form_quizzes');
        Schema::table('option_choices', function (Blueprint $table) {
            $table->dropForeign('fk_opt_choice_next_sec');
        });
        Schema::dropIfExists('form_sections');
        Schema::dropIfExists('form_shared');
        Schema::table('form_bank_entries', function (Blueprint $table) {
            $table->dropForeign('fk_fbank_current_ver');
        });
        Schema::dropIfExists('form_versions');
        Schema::dropIfExists('form_bank_entries');
    }
};
