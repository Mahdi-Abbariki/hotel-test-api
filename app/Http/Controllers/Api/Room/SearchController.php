<?php

namespace App\Http\Controllers\Api\Room;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Room\SearchRequest;
use App\Models\Room;
use App\Services\Room\RoomService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Rooms')]
class SearchController extends Controller
{
    public function __construct(private readonly RoomService $service) {}

    /**
     * @response array{
     *     data: \App\Http\Resources\RoomResource[],
     *     current_page: int,
     *     from: int,
     *     to: int,
     *     per_page: int,
     *     path: string,
     *     first_page_url: string,
     *     last_page: int,
     *     last_page_url: string,
     *     links: array<array{
     *         url: ?string,
     *         label: string,
     *         page: ?int,
     *         active: bool
     *     }>,
     *     next_page_url: ?string,
     *     prev_page_url: ?string,
     *     total: int
     * }
     */
    public function __invoke(SearchRequest $request): JsonResponse
    {
        $page = $request->integer('page', 1);

        $rooms = $this->service
            ->search($request->validated(), $page)
            ->through(fn (Room $room) => $room->toResource());

        return response()->json($rooms);
    }
}
