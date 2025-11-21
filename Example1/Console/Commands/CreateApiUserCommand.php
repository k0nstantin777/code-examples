<?php

declare(strict_types=1);

namespace App\Services\Example1\Console\Commands;

use App\Services\Example1\Entities\Commands\ApiUser\CreateCommand;
use App\Services\Example1\Entities\Queries\ApiUserFetcher;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class CreateApiUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'edb:create-user
                            {--username= : The username for authentication}
                            {--password= : The password (will be prompted if not provided)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new API user';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $username = $this->option('username') ?: $this->ask('Enter username');

        $existUser = app(ApiUserFetcher::class)->search([
            'username' => (string) $username,
            'limit' => 1,
        ], lazy: true);
        // Check if username already exists
        if ($existUser->isNotEmpty()) {
            $this->error("User with username '{$username}' already exists!");

            return self::FAILURE;
        }

        // Get or generate password
        $password = $this->option('password');
        if (! $password) {
            $password = $this->secret('Enter password (leave empty to generate)');
            if (! $password) {
                $password = Str::random(16);
                $this->info("Generated password: {$password}");
            } else {
                $passwordConfirm = $this->secret('Confirm password');
                if ($password !== $passwordConfirm) {
                    $this->error('Passwords do not match!');

                    return self::FAILURE;
                }
            }
        }

        // Create user
        $user = app(CreateCommand::class)->execute([
            'name' => (string) $username,
            'username' => (string) $username,
            'password' => (string) $password,
        ]);

        $this->info('API User created successfully!');
        $this->newLine();

        // Display user information
        $this->table(
            ['Field', 'Value'],
            [
                ['ID', $user->id],
                ['Name', $user->name],
                ['Username', $user->username],
                ['Active', $user->active ? 'Yes' : 'No'],
            ]
        );

        return self::SUCCESS;
    }
}
