<?php

declare(strict_types=1);

namespace Src\Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Src\Application\Notification\Commands\SendNotificationCommand;
use Src\Application\Notification\DTOs\SendNotificationDTO;
use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationStatus;
use Src\Domain\Notification\Models\Notification;
use Src\Presentation\Http\Requests\SendNotificationRequest;
use Src\Presentation\Http\Requests\UserNotificationHistoryRequest;
use Src\Presentation\Http\Resources\NotificationResource;

class NotificationController extends Controller
{
    public function store(
        SendNotificationRequest $request,
        SendNotificationCommand $command,
    ): JsonResponse {
        $dto = SendNotificationDTO::fromArray($request->validated());
        $id = $command->execute($dto);

        return new NotificationResource(
            Notification::findOrFail($id)
        )
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): NotificationResource
    {
        $notification = Notification::findOrFail($id);

        return new NotificationResource($notification);
    }

    public function userHistory(
        int $userId,
        UserNotificationHistoryRequest $request,
    ): AnonymousResourceCollection {
        $query = Notification::where('user_id', $userId);

        if ($request->has('status')) {
            $query->where('status', NotificationStatus::from($request->input('status')));
        }

        if ($request->has('channel')) {
            $query->where('channel', NotificationChannel::from($request->input('channel')));
        }

        if ($request->has('date_from')) {
            $query->where('created_at', '>=', $request->input('date_from'));
        }

        if ($request->has('date_to')) {
            $query->where('created_at', '<=', $request->input('date_to'));
        }

        $notifications = $query->orderByDesc('created_at')
            ->paginate($request->integer('limit', 50));

        return NotificationResource::collection($notifications);
    }
}
