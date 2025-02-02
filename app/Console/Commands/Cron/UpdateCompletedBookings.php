<?php

namespace App\Console\Commands\Cron;

use App\Enums\Booking\StatusEnum;
use App\Services\BookingService;
use App\Services\UserService;
use Illuminate\Console\Command;

class UpdateCompletedBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-completed-bookings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * @var BookingService $bookingService
     */
    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        parent::__construct();
        $this->bookingService = $bookingService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $statuses = [StatusEnum::CONFIRMED->value, StatusEnum::PENDING->value];

        $bookings = $this->bookingService->allWhereIn('status', $statuses, ['freelancer.country']);

        foreach ($bookings as $booking) {
            $freelancer = $booking->freelancer;
            $timeZone = $freelancer->country->timezones[0]['zoneName'];
            $currentDate = now()->setTimezone($timeZone)->toDateString();
            $currentHour = (int) now()->setTimezone($timeZone)->format('H');

            $bookingDate = $booking->date;
            $bookingTime = $booking->time; // morning, afternoon, evening

            // Determine if booking is in the past, future, or current
            if ($currentDate > $bookingDate) {
                // If booking was yesterday or earlier, mark it as completed
                $newStatus = StatusEnum::COMPLETED->value;
            } elseif ($currentDate == $bookingDate) {
                // If booking is today, determine if the time has passed
                $currentSlot = ($currentHour >= 6 && $currentHour < 12) ? 'morning'
                    : (($currentHour >= 12 && $currentHour < 18) ? 'afternoon'
                        : (($currentHour >= 18 && $currentHour < 24) ? 'evening' : null));

                if ($bookingTime === 'morning' && $currentSlot !== 'morning') {
                    $newStatus = StatusEnum::COMPLETED->value;
                } elseif ($bookingTime === 'afternoon' && $currentSlot === 'evening') {
                    $newStatus = StatusEnum::COMPLETED->value;
                } else {
                    continue; // Skip if the booking time hasn't passed yet
                }
            } else {
                continue; // Future bookings remain unchanged
            }

            // If status was pending, mark as rejected, otherwise mark as completed
            $booking->update([
                'status' => $booking->status === StatusEnum::PENDING
                    ? StatusEnum::REJECTED->value
                    : $newStatus
            ]);
        }
    }
}
