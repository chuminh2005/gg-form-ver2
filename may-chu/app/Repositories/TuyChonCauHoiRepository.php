<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

/**
 * Thao tac 8 bang tuy chon cau hoi dung khoa chinh ghep / 1-1 theo id_quiz_version:
 * option_text_config, text_conditions, text_keywords, option_choices,
 * option_scales, grid_rows, grid_columns, option_choice_grid.
 */
class TuyChonCauHoiRepository
{
    /**
     * Tai gom tuy chon cho nhieu cau hoi cung luc (tan dung Clustered Index InnoDB).
     *
     * @param  array<int>  $dsIdQuizVersion
     * @return array<string, \Illuminate\Support\Collection>
     */
    public function taiTheoDanhSachPhienBan(array $dsIdQuizVersion): array
    {
        if ($dsIdQuizVersion === []) {
            return [];
        }

        return [
            'option_text_config' => DB::table('option_text_config')->whereIn('id_quiz_version', $dsIdQuizVersion)->get()->keyBy('id_quiz_version'),
            'text_conditions' => DB::table('text_conditions')->whereIn('id_quiz_version', $dsIdQuizVersion)->orderBy('condition_no')->get()->groupBy('id_quiz_version'),
            'text_keywords' => DB::table('text_keywords')->whereIn('id_quiz_version', $dsIdQuizVersion)->orderBy('keyword_no')->get()->groupBy('id_quiz_version'),
            'option_choices' => DB::table('option_choices')->whereIn('id_quiz_version', $dsIdQuizVersion)->orderBy('order_index')->get()->groupBy('id_quiz_version'),
            'option_scales' => DB::table('option_scales')->whereIn('id_quiz_version', $dsIdQuizVersion)->get()->keyBy('id_quiz_version'),
            'grid_rows' => DB::table('grid_rows')->whereIn('id_quiz_version', $dsIdQuizVersion)->orderBy('order_index')->get()->groupBy('id_quiz_version'),
            'grid_columns' => DB::table('grid_columns')->whereIn('id_quiz_version', $dsIdQuizVersion)->orderBy('order_index')->get()->groupBy('id_quiz_version'),
            'option_choice_grid' => DB::table('option_choice_grid')->whereIn('id_quiz_version', $dsIdQuizVersion)->get()->groupBy('id_quiz_version'),
        ];
    }
}
