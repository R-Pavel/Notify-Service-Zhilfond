<?php

declare(strict_types=1);

namespace Src\Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Src\Application\Notification\Commands\RetryAllFailedCommand;
use Src\Application\Notification\Commands\RetryNotificationCommand;
use Src\Application\Notification\Commands\SendBulkNotificationCommand;
use Src\Application\Notification\Commands\SendNotificationCommand;
use Src\Application\Notification\DTOs\SendNotificationDTO;
use Src\Application\Notification\Queries\GetNotificationQuery;
use Src\Application\Notification\Queries\ListNotificationsQuery;
use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationStatus;

class NotificationController extends Controller
{
    public function store(
        Request $request,
        SendNotificationCommand $command,
    ): JsonResponse {
        $dto = SendNotificationDTO::fromArray($request->validated());
        $result = $command->execute($dto);

        return response()->json($result->toArray(), 201);
    }

    public function storeBulk(
        Request $request,
        SendBulkNotificationCommand $command,
    ): JsonResponse {
        $dtos = array_map(
            fn (array $data) => SendNotificationDTO::fromArray($data),
            $request->validated('notifications'),
        );

        $results = $command->execute($dtos);

        return response()->json([
            'results' => array_map(fn ($r) => $r->toArray(), $results),
        ], 201);
    }

    public function show(
        int $id,
        GetNotificationQuery $query,
    ): JsonResponse {
        $notification = $query->execute($id);

        return response()->json([
            'id' => $notification->id,
            'type' => $notification->type,
            'channel' => $notification->channel->value,
            'recipient' => $notification->recipient,
            'status' => $notification->status->value,
            'priority' => $notification->priority->value,
            'payload' => $notification->payload,
            'attempts' => $notification->attempts,
            'max_attempts' => $notification->max_attempts,
            'last_error' => $notification->last_error,
            'created_at' => $notification->created_at->toIso8601String(),
            'sent_at' => $notification->sent_at?->toIso8601String(),
            'delivered_at' => $notification->delivered_at?->toIso8601String(),
        ]);
    }

    public function index(
        Request $request,
        ListNotificationsQuery $query,
    ): JsonResponse {
        $status = $request->has('status')
            ? NotificationStatus::from($request->input('status'))
            : null;

        $channel = $request->has('channel')
            ? NotificationChannel::from($request->input('channel'))
            : null;

        $notifications = $query->execute(
            status: $status,
            channel: $channel,
            limit: $request->integer('limit', 50),
        );

        return response()->json([
            'data' => array_map(fn ($n) => [
                'id' => $n->id,
                'type' => $n->type,
                'channel' => $n->channel->value,
                'status' => $n->status->value,
                'priority' => $n->priority->value,
                'created_at' => $n->created_at->toIso8601String(),
            ], $notifications),
        ]);
    }

    public function retry(
        int $id,
        RetryNotificationCommand $command,
    ): JsonResponse {
        $result = $command->execute($id);

        return response()->json($result->toArray());
    }

    public function retryAll(
        RetryAllFailedCommand $command,
    ): JsonResponse {
        $count = $command->execute();

        return response()->json([
            'retried_count' => $count,
        ]);
    }
}
