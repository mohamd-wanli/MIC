<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('mic:remove-test-import {year} {sourceId}', function () {
    if (config('registry.branch') !== 'A') {
        $this->error('Run on Building A only.');
        return 1;
    }

    $year = $this->argument('year');
    $id = $this->argument('sourceId');
    if (!preg_match('/^[0-9]{4}$/D', $year) || !preg_match('/^[1-9][0-9]*$/D', $id)) {
        $this->error('Enter a four-digit year and the numeric student ID from B.');
        return 1;
    }
    $query = DB::table('annual_imports')->where('branch', 'B')
        ->where('year', $year)->where('source_id', $id);
    $row = $query->first();
    if (!$row) {
        $this->error('No matching import from B.');
        return 1;
    }
    if (DB::table('branch_students')->where('annual_import_id', $row->id)->exists()) {
        $this->error('This import has a certificate history. The annual-only command cannot delete it.');
        return 1;
    }
    $this->line("B student $id | $row->fullname | year $year | official number $row->year_number");
    if (!$this->confirm('Already deleted this test student on B? Permanently remove this imported entry on A?')) {
        return 0;
    }
    $removed = $query->where('id', $row->id)->where('fullname', $row->fullname)->delete();
    $this->info($removed ? 'Test import removed. Counter unchanged.' : 'Record changed. Review again.');
    return $removed ? 0 : 1;
})->purpose('Remove a confirmed test entry from the imported annual register only');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();
