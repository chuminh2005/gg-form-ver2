<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Option 1-1: PK kiem FK = id_quiz_version
        Schema::create('option_text_config', function (Blueprint $table) {
            $table->unsignedBigInteger('id_quiz_version')->primary();
            $table->string('img_url', 500)->nullable();
            $table->boolean('has_condition')->default(false);
            $table->enum('keyword_match_mode', ['any', 'all', 'weighted'])->default('any');
            $table->boolean('case_sensitive')->default(false);
            $table->text('explain')->nullable();

            $table->foreign('id_quiz_version', 'fk_opt_text_qver')
                ->references('id_quiz_version')->on('quiz_versions')->cascadeOnDelete();
        });

        Schema::create('text_conditions', function (Blueprint $table) {
            $table->unsignedBigInteger('id_quiz_version');
            $table->unsignedInteger('condition_no');
            $table->enum('input_type', ['text', 'num', 'email', 'date', 'regex'])->default('text');
            $table->string('min_value', 100)->nullable();
            $table->string('max_value', 100)->nullable();
            $table->string('regex_pattern', 255)->nullable();
            $table->string('error_message', 255)->nullable();

            $table->primary(['id_quiz_version', 'condition_no']);
            $table->foreign('id_quiz_version', 'fk_text_cond_qver')
                ->references('id_quiz_version')->on('option_text_config')->cascadeOnDelete();
        });

        Schema::create('text_keywords', function (Blueprint $table) {
            $table->unsignedBigInteger('id_quiz_version');
            $table->unsignedInteger('keyword_no');
            $table->string('keyword', 255);
            $table->decimal('score_weight', 5, 2)->default(1.00);
            $table->boolean('is_required')->default(false);

            $table->primary(['id_quiz_version', 'keyword_no']);
            $table->foreign('id_quiz_version', 'fk_text_kw_qver')
                ->references('id_quiz_version')->on('option_text_config')->cascadeOnDelete();
        });

        Schema::create('option_choices', function (Blueprint $table) {
            $table->unsignedBigInteger('id_quiz_version');
            $table->unsignedInteger('option_no'); // ma co dinh, khong doi khi keo-tha
            $table->text('label_text');
            $table->string('img_url', 500)->nullable();
            $table->boolean('is_correct')->default(false);
            $table->text('explain')->nullable();
            $table->unsignedInteger('order_index')->default(0); // thu tu hien thi
            $table->unsignedBigInteger('next_section_id')->nullable(); // FK duoc gan o migration 000005

            $table->primary(['id_quiz_version', 'option_no']);
            $table->foreign('id_quiz_version', 'fk_opt_choice_qver')
                ->references('id_quiz_version')->on('quiz_versions')->cascadeOnDelete();
        });

        Schema::create('option_scales', function (Blueprint $table) {
            $table->unsignedBigInteger('id_quiz_version')->primary();
            $table->integer('min_val')->default(1);
            $table->integer('max_val')->default(5);
            $table->string('min_label', 100)->nullable();
            $table->string('max_label', 100)->nullable();
            $table->string('img_url', 500)->nullable();
            $table->integer('target_value')->nullable();
            $table->text('explain')->nullable();

            $table->foreign('id_quiz_version', 'fk_opt_scale_qver')
                ->references('id_quiz_version')->on('quiz_versions')->cascadeOnDelete();
        });

        Schema::create('grid_rows', function (Blueprint $table) {
            $table->unsignedBigInteger('id_quiz_version');
            $table->unsignedInteger('index_row'); // ma hang co dinh
            $table->unsignedInteger('order_index')->default(0);
            $table->text('row_label');

            $table->primary(['id_quiz_version', 'index_row']);
            $table->foreign('id_quiz_version', 'fk_grid_rows_qver')
                ->references('id_quiz_version')->on('quiz_versions')->cascadeOnDelete();
        });

        Schema::create('grid_columns', function (Blueprint $table) {
            $table->unsignedBigInteger('id_quiz_version');
            $table->unsignedInteger('index_column'); // ma cot co dinh
            $table->unsignedInteger('order_index')->default(0);
            $table->text('col_label');

            $table->primary(['id_quiz_version', 'index_column']);
            $table->foreign('id_quiz_version', 'fk_grid_cols_qver')
                ->references('id_quiz_version')->on('quiz_versions')->cascadeOnDelete();
        });

        Schema::create('option_choice_grid', function (Blueprint $table) {
            $table->unsignedBigInteger('id_quiz_version');
            $table->unsignedInteger('index_row');
            $table->unsignedInteger('index_column');
            $table->boolean('is_correct')->default(false);
            $table->text('explain')->nullable();

            $table->primary(['id_quiz_version', 'index_row', 'index_column']);
            $table->index(['id_quiz_version', 'index_column'], 'idx_ocg_qver_col');

            $table->foreign(['id_quiz_version', 'index_row'], 'fk_ocg_row')
                ->references(['id_quiz_version', 'index_row'])->on('grid_rows')->cascadeOnDelete();
            $table->foreign(['id_quiz_version', 'index_column'], 'fk_ocg_col')
                ->references(['id_quiz_version', 'index_column'])->on('grid_columns')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('option_choice_grid');
        Schema::dropIfExists('grid_columns');
        Schema::dropIfExists('grid_rows');
        Schema::dropIfExists('option_scales');
        Schema::dropIfExists('option_choices');
        Schema::dropIfExists('text_keywords');
        Schema::dropIfExists('text_conditions');
        Schema::dropIfExists('option_text_config');
    }
};
