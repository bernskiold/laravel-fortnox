<?php

namespace BernskioldMedia\Fortnox\Resources;

use Carbon\Carbon;

/**
 * An employee's working hours on a day.
 */
class ScheduleTime extends BaseResource
{
    public function get(int|string $employeeId, Carbon $date): object
    {
        return $this->record($this->client->get($this->path($employeeId, $date->format('Y-m-d'))));
    }

    public function update(int|string $employeeId, Carbon $date, array $data): object
    {
        return $this->record($this->client->put($this->path($employeeId, $date->format('Y-m-d')), $data));
    }

    /**
     * Goes back to the hours in the employee's schedule.
     */
    public function reset(int|string $employeeId, Carbon $date): object
    {
        return $this->record($this->client->put($this->path($employeeId, $date->format('Y-m-d'), 'resetday')));
    }

    protected function getEndpoint(): string
    {
        return 'scheduletimes';
    }
}
