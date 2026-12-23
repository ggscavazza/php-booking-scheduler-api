<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\BookingSlot;
use DateTimeImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class BookingController
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'resource_id' => ['required', 'string', 'max:64'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:32'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date'],
        ]);

        $slot = new BookingSlot(
            new DateTimeImmutable($data['starts_at']),
            new DateTimeImmutable($data['ends_at']),
        );

        return DB::transaction(function () use ($data, $slot): JsonResponse {
            $conflict = DB::table('bookings')
                ->where('resource_id', $data['resource_id'])
                ->where('status', 'CONFIRMED')
                ->where('starts_at', '<', $slot->endsAt->format('c'))
                ->where('ends_at', '>', $slot->startsAt->format('c'))
                ->lockForUpdate()
                ->exists();

            if ($conflict) {
                return response()->json([
                    'error' => 'Selected time slot overlaps an existing confirmed booking.',
                ], 409);
            }

            $id = (string) Str::uuid();
            DB::table('bookings')->insert([
                'id' => $id,
                'resource_id' => $data['resource_id'],
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'] ?? null,
                'starts_at' => $slot->startsAt->format('c'),
                'ends_at' => $slot->endsAt->format('c'),
                'status' => 'CONFIRMED',
            ]);

            return response()->json([
                'id' => $id,
                'status' => 'CONFIRMED',
                'duration_minutes' => $slot->durationMinutes(),
            ], 201);
        });
    }
}
