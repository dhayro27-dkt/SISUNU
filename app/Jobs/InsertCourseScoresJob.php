<?php

namespace App\Jobs;

use App\Models\CourseScore;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class InsertCourseScoresJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $dataCourseScores;

    /**
     * Create a new job instance.
     */
    public function __construct($dataCourseScores)
    {
        $this->dataCourseScores = $dataCourseScores;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        CourseScore::insert($this->dataCourseScores);
    }
}
