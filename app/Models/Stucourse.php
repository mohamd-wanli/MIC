<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stucourse extends Model
{
    use SoftDeletes;

    protected $table = 'stucourse';

    // Older group assignments apply by student until this enrollment has its own assignment.
    public static function joinCertificateGroup($join): void
    {
        $join->on('certificatestudent.student_id', '=', 'stucourse.student_id')
            ->where(function ($match) {
                $match->whereColumn('certificatestudent.enrollment_id', 'stucourse.id')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('certificatestudent.enrollment_id')
                            ->whereNotExists(function ($query) {
                                $query->selectRaw('1')->from('certificatestudent as scoped')
                                    ->whereColumn('scoped.enrollment_id', 'stucourse.id');
                            });
                    });
            });
    }
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'student_id',
         'course_id',
         'page_number',
         'general_number',
         'grade',
         'coursegrade',
         'result',
         'year_number',
         'serial_number',
         'printed_at',
         'note',




        ];
}
