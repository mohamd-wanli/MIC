<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class StudentYearNumberService
{
    // Both local registrations and file imports must hold this lock until commit.
    public function lockYear(int $year): int
    {
        if (!DB::transactionLevel()) {
            throw new RuntimeException('Yearly numbering requires a transaction.');
        }

        DB::table('year_number_counters')->insertOrIgnore([
            'year' => $year, 'last_number' => 0,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $counter = DB::table('year_number_counters')->where('year', $year)
            ->lockForUpdate()->first();
        if (!$counter) {
            throw new RuntimeException('Cannot initialize yearly counter.');
        }

        $last = (int) $counter->last_number;
        foreach (['student_year_numbers', 'annual_imports'] as $table) {
            $highest = DB::table($table)->where('year', $year)
                ->orderByDesc('year_number')->lockForUpdate()->value('year_number');
            $last = max($last, (int) $highest);
        }
        if ($last > (int) $counter->last_number) {
            $this->advance($year, $last);
        }

        return $last;
    }

    public function advance(int $year, int $number): void
    {
        DB::table('year_number_counters')->where('year', $year)
            ->where('last_number', '<', $number)
            ->update(['last_number' => $number, 'updated_at' => now()]);
    }

    public function getOrCreate(int $studentId, int $year): int
    {
        $last = $this->lockYear($year);
        $existing = DB::table('student_year_numbers')
            ->where('student_id', $studentId)->where('year', $year)
            ->lockForUpdate()->value('year_number');
        if ($existing !== null) {
            return (int) $existing;
        }

        $number = $last + 1;
        DB::table('student_year_numbers')->insert([
            'student_id' => $studentId, 'year' => $year, 'year_number' => $number,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->advance($year, $number);

        return $number;
    }
}
