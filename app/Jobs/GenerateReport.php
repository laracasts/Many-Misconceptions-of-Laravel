<?php

namespace App\Jobs;

use App\Models\Report;
use App\Services\Reports\PDF;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class GenerateReport implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Report $report)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // This happens during the HTTP request
        // User waits while this completes
        $data = DB::table('orders')
            ->whereBetween('created_at', [
                $this->report->start_date, $this->report->end_date])
            ->get();
        
        $pdf = PDF::loadView('reports.template', ['data' => $data]);
        $this->report->update(['file_path' => $pdf->save()]);
    }
}
