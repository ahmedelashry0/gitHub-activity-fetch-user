<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class FetchUsergithubEventsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'github-activity:fetch-user {username}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch GitHub user activity events';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userName = $this->argument('username');
        $this->info("Fetching GitHub activity events for user: {$userName}");

        $response = Http::get("https://api.github.com/users/{$userName}/events");
        if ($response->successful()) {
            $events = $response->json();
            if (empty($events)) {
                $this->info("No activity events found for user: {$userName}");
            } else {
                foreach ($events as $event) {
                    $this->info("Event Type: {$event['type']}, Repo: {$event['repo']['name']}, Created At: {$event['created_at']}");
                }
            }
        } else {
            $this->error("Failed to fetch events for user: {$userName}. HTTP Status: {$response->status()}");
        }
    }
}
