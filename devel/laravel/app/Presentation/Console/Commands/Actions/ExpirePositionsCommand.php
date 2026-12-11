<?php

declare(strict_types=1);

namespace App\Presentation\Console\Commands\Actions;

use App\Application\{
    Procedures\Expiration\RetireExpirablePositions,
};

use App\Foundation\Date;

use Illuminate\Console\Command;

class ExpirePositionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'positions:expire {--as-of= : Date through which positions should be expired}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire positions which are past their expiration date';

    public function __construct(
        private readonly RetireExpirablePositions $useCase,
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $asOf = Date::fromString($this->option('as-of'));

        $result = $this->useCase->handle($asOf);
        $retiredCount = $result->retiredCount();

        $this->info("Expired {$retiredCount} positions.");

        return Command::SUCCESS;
    }
}
