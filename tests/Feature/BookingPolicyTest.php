<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Booking;
use App\Models\Studio;
use App\Models\StudioType;
use App\Policies\BookingPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingPolicyTest extends TestCase
{
    use RefreshDatabase;

    private function createBookingFor(User $user): Booking
    {
        $studioType = StudioType::create([
            'name' => 'Studio Test',
            'description' => 'Studio untuk pengujian',
        ]);

        $studio = Studio::create([
            'studio_type_id' => $studioType->id,
            'name' => 'Studio Band Test',
            'description' => 'Studio pengujian',
            'hourly_rate' => 100000,
            'capacity' => 5,
            'status' => 'available',
        ]);

        return Booking::create([
            'user_id' => $user->id,
            'studio_id' => $studio->id,
            'booking_date' => now()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'duration_hours' => 2,
            'total_cost' => 200000,
            'status' => 'pending',
        ]);
    }

   public function test_admin_can_view_any_booking(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'user']);
        $booking = $this->createBookingFor($owner);

        $this->assertTrue(
            $admin->can('view', $booking)
        );
    }

    public function test_user_can_view_own_booking(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $booking = $this->createBookingFor($user);

        $this->assertTrue(
            (new BookingPolicy())->view($user, $booking)
        );
    }

    public function test_user_cannot_view_another_users_booking(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $booking = $this->createBookingFor($owner);

        $this->assertFalse(
            (new BookingPolicy())->view($otherUser, $booking)
        );
    }

    public function test_user_can_update_own_booking(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $booking = $this->createBookingFor($user);

        $this->assertTrue(
            (new BookingPolicy())->update($user, $booking)
        );
    }

    public function test_user_cannot_delete_another_users_booking(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $booking = $this->createBookingFor($owner);

        $this->assertFalse(
            (new BookingPolicy())->delete($otherUser, $booking)
        );
    }
}
