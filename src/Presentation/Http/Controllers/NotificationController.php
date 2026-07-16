<?php

declare(strict_types=1);

namespace Src\Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Src\Application\Notification\Commands\SendNotificationCommand;
use Src\Application\Notification\DTOs\SendNotificationDTO;
use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationStatus;
use Src\Domain\Notification\Models\Notification;

class NotificationController extends Controller
{
    public function store(
        Request $request,
        SendNotificationCommand $command,
    ): JsonResponse {
        $dto = SendNotificationDTO::fromArray($request->validated());
        $id = $command->execute($dto);

        return response()->json(['id' => $id], 201);
    }

    public function show(int $id): JsonResponse
    {
        $notification = Notification::findOrFail($id);

        return response()->json([
            'id' => $notification->id,
            'user_id' => $notification->user_id,
            'channel' => $notification->channel->value,
            'status' => $notification->status->value,
            'text' => $notification->text,
            'external_id' => $notification->external_id,
            'error_message' => $notification->error_message,
            'delivered_at' => $notification->delivered_at?->toIso8601String(),
            'created_at' => $notification->created_at->toIso8601String(),
            'updated_at' => $notification->updated_at->toIso8601String(),
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $query = Notification::query();

        if ($request->has('status')) {
            $query->where('status', NotificationStatus::from($request->input('status')));
        }

        if ($request->has('channel')) {
            $query->where('channel', NotificationChannel::from($request->input('channel')));
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        $notifications = $query->orderByDesc('created_at')
            ->limit($request->integer('limit', 50))
            ->get();

        return response()->json([
            'data' => $notifications->map(fn ($n) => [
                'id' => $n->id,
                'user_id' => $n->user_id,
                'channel' => $n->channel->value,
                'status' => $n->status->value,
                'text' => $n->text,
                'created_at' => $n->created_at->toIso8601String(),
            ]),
        ]);
    }
}
