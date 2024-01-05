<?php

namespace App\Jobs;

use App\Models\DifficultyIndex;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class InsertDifficultyIndicesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $difficultyIndices;

    /**
     * Create a new job instance.
     */
    public function __construct($difficultyIndices)
    {
        $this->difficultyIndices = $difficultyIndices;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        DifficultyIndex::insert($this->difficultyIndices);
    }
}
