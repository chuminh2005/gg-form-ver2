<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_submissions', function (Blueprint $table) {
            $table->bigIncrements('id_submission');
            $table->unsignedBigInteger('id_form_version');
            $table->unsignedBigInteger('id_user')->nullable(); // NULL neu cho phep lam an danh
            $table->unsignedInteger('attempt_number')->default(1);
            $table->enum('status', ['in_progress', 'submitted', 'graded'])->default('in_progress');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->decimal('total_score', 8, 2)->nullable();
            $table->decimal('max_possible_score', 8, 2)->nullable();

            $table->index(['id_form_version', 'id_user'], 'idx_sub_fver_user');
            $table->foreign('id_form_version', 'fk_sub_fver')
                ->references('id_form_version')->on('form_versions');
            $table->foreign('id_user', 'fk_sub_user')
                ->references('id_user')->on('users')->nullOnDelete();
        });

        Schema::create('submission_quiz_snapshots', function (Blueprint $table) {
            $table->bigIncrements('id_snapshot');
            $table->unsignedBigInteger('id_submission');
            $table->unsignedBigInteger('id_quiz_version');
            $table->unsignedInteger('display_order')->default(0);
            $table->decimal('allocated_points', 6, 2)->default(0.00);

            $table->unique(['id_submission', 'id_quiz_version'], 'uq_snap_sub_qver');
            $table->foreign('id_submission', 'fk_snap_sub')
                ->references('id_submission')->on('form_submissions')->cascadeOnDelete();
            $table->foreign('id_quiz_version', 'fk_snap_qver')
                ->references('id_quiz_version')->on('quiz_versions');
        });

        Schema::create('response_answers', function (Blueprint $table) {
            $table->bigIncrements('id_answer');
            $table->unsignedBigInteger('id_submission');
            $table->unsignedBigInteger('id_quiz_version');
            $table->text('answer_text')->nullable();
            $table->integer('scale_value')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->decimal('auto_score', 6, 2)->nullable();
            $table->decimal('manual_score', 6, 2)->nullable();
            $table->unsignedBigInteger('graded_by')->nullable();
            $table->timestamp('graded_at')->nullable();
            $table->text('grader_feedback')->nullable();

            $table->unique(['id_submission', 'id_quiz_version'], 'uq_ans_sub_qver');
            $table->unique(['id_answer', 'id_quiz_version'], 'uq_ans_id_qver');

            $table->foreign('id_submission', 'fk_ans_sub')
                ->references('id_submission')->on('form_submissions')->cascadeOnDelete();
            $table->foreign('id_quiz_version', 'fk_ans_qver')
                ->references('id_quiz_version')->on('quiz_versions');
            $table->foreign('graded_by', 'fk_ans_graded_by')
                ->references('id_user')->on('users')->nullOnDelete();
        });

        // PK ghep + FK ghep dam bao dap an thuoc dung cau hoi & khong trung lua chon
        Schema::create('response_answer_choices', function (Blueprint $table) {
            $table->unsignedBigInteger('id_answer');
            $table->unsignedBigInteger('id_quiz_version');
            $table->unsignedInteger('option_no');

            $table->primary(['id_answer', 'id_quiz_version', 'option_no'], 'pk_rac');
            $table->index(['id_quiz_version', 'option_no'], 'idx_rac_qver_opt');

            $table->foreign(['id_answer', 'id_quiz_version'], 'fk_rac_answer')
                ->references(['id_answer', 'id_quiz_version'])->on('response_answers')->cascadeOnDelete();
            $table->foreign(['id_quiz_version', 'option_no'], 'fk_rac_option')
                ->references(['id_quiz_version', 'option_no'])->on('option_choices');
        });

        Schema::create('response_answer_grid', function (Blueprint $table) {
            $table->unsignedBigInteger('id_answer');
            $table->unsignedBigInteger('id_quiz_version');
            $table->unsignedInteger('index_row');
            $table->unsignedInteger('index_column');

            $table->primary(['id_answer', 'id_quiz_version', 'index_row', 'index_column'], 'pk_rag');
            $table->index(['id_quiz_version', 'index_row'], 'idx_rag_qver_row');
            $table->index(['id_quiz_version', 'index_column'], 'idx_rag_qver_col');

            $table->foreign(['id_answer', 'id_quiz_version'], 'fk_rag_answer')
                ->references(['id_answer', 'id_quiz_version'])->on('response_answers')->cascadeOnDelete();
            $table->foreign(['id_quiz_version', 'index_row'], 'fk_rag_row')
                ->references(['id_quiz_version', 'index_row'])->on('grid_rows');
            $table->foreign(['id_quiz_version', 'index_column'], 'fk_rag_col')
                ->references(['id_quiz_version', 'index_column'])->on('grid_columns');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('response_answer_grid');
        Schema::dropIfExists('response_answer_choices');
        Schema::dropIfExists('response_answers');
        Schema::dropIfExists('submission_quiz_snapshots');
        Schema::dropIfExists('form_submissions');
    }
};
