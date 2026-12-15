<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

/**
 * Thao tac 2 bang luu lua chon tra loi dung khoa chinh ghep:
 * response_answer_choices (id_answer, id_quiz_version, option_no)
 * response_answer_grid (id_answer, id_quiz_version, index_row, index_column).
 */
class LuaChonTraLoiRepository
{
    /**
     * @param  array<int>  $dsOptionNo
     */
    public function thayTheLuaChonTracNghiem(int $idAnswer, int $idQuizVersion, array $dsOptionNo): void
    {
        DB::table('response_answer_choices')->where('id_answer', $idAnswer)->delete();

        $rows = array_map(fn (int $optNo) => [
            'id_answer' => $idAnswer,
            'id_quiz_version' => $idQuizVersion,
            'option_no' => $optNo,
        ], array_values(array_unique($dsOptionNo)));

        if ($rows !== []) {
            DB::table('response_answer_choices')->insert($rows);
        }
    }

    /**
     * @param  array<array{index_row:int, index_column:int}>  $dsOChon
     */
    public function thayTheLuaChonLuoi(int $idAnswer, int $idQuizVersion, array $dsOChon): void
    {
        DB::table('response_answer_grid')->where('id_answer', $idAnswer)->delete();

        $rows = array_map(fn (array $o) => [
            'id_answer' => $idAnswer,
            'id_quiz_version' => $idQuizVersion,
            'index_row' => (int) $o['index_row'],
            'index_column' => (int) $o['index_column'],
        ], $dsOChon);

        if ($rows !== []) {
            DB::table('response_answer_grid')->insert($rows);
        }
    }
}
