<?php

namespace App\Http\Controllers;

use App\Models\InformationEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Http\Controllers\AdditionalController as Additional;

class InformationEventsController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
    }

    /**
     * Simple test endpoint
     */
    public function test()
    {
        return response()->json([
            'status' => 200,
            'message' => 'Information Events Controller is working',
            'data' => [
                'timestamp' => Carbon::now(),
                'table_exists' => \Schema::hasTable('information_events')
            ]
        ]);
    }

    /**
     * Display a listing of information events
     */
    public function index(Request $request)
    {
        $checkPermission = $this->additional->checkPermission($request, 'InformationEventsController', 'method_read');
        if ($checkPermission) {
            try {
                $limit = $request->get('limit', 10);
                $page = $request->get('page', 1);
                $sortField = $request->get('sort_field', 'created_at');
                $sortType = $request->get('sort_type', 'desc');
                $search = $request->get('search', '');
                $status = $request->get('status', ''); // active, upcoming, ongoing, past
                $source = $request->get('source', ''); // user or admin

                $query = InformationEvent::query();

                // Search functionality
                if (!empty($search)) {
                    $query->where(function($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%')
                          ->orWhere('description', 'like', '%' . $search . '%');
                    });
                }

                // Status filtering
                switch ($status) {
                    case 'active':
                        $query->active();
                        break;
                    case 'upcoming':
                        $query->active()->upcoming();
                        break;
                    case 'ongoing':
                        $query->active()->ongoing();
                        break;
                    case 'past':
                        $query->active()->past();
                        break;
                }

                // For user source, only show active events
                if ($source === 'user') {
                    $query->active();
                }

                // Sorting
                $allowedSortFields = ['id', 'name', 'start_date', 'end_date', 'created_at'];
                if (in_array($sortField, $allowedSortFields)) {
                    $query->orderBy($sortField, $sortType);
                } else {
                    $query->orderBy('start_date', 'asc');
                }

                // Pagination
                $events = $query->paginate($limit, ['*'], 'page', $page);

                // Transform data for response
                $events->getCollection()->transform(function ($event) {
                    return [
                        'id' => $event->id,
                        'name' => $event->name,
                        'description' => $event->description,
                        'image' => $event->image,
                        'start_date' => $event->start_date,
                        'end_date' => $event->end_date,
                        'link_event' => $event->link_event,
                        'is_active' => $event->is_active,
                        'status' => $event->status,
                        'formatted_start_date' => $event->formatted_start_date,
                        'formatted_end_date' => $event->formatted_end_date,
                        'date_range' => $event->date_range,
                        'duration_in_days' => $event->duration_in_days,
                        'created_at' => $event->created_at,
                        'updated_at' => $event->updated_at
                    ];
                });

                return response()->json([
                    'status' => 200,
                    'message' => 'Information events retrieved successfully',
                    'datas' => [
                        'data' => $events->items(),
                        'current_page' => $events->currentPage(),
                        'last_page' => $events->lastPage(),
                        'per_page' => $events->perPage(),
                        'total' => $events->total()
                    ]
                ]);

            } catch (\Exception $e) {
                return response()->json([
                    'status' => 500,
                    'message' => 'Internal server error',
                    'errors' => ['message' => [$e->getMessage()]]
                ], 500);
            }
        } else {
            return $checkPermission;
        }
    }

    public function store(Request $request)
    {
        $auth = $request->auth;
        $checkPermission = $this->additional->checkPermission($request, 'InformationEventsController', 'method_create');
        if ($checkPermission) {
            try {
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:255',
                    'description' => 'nullable|string',
                    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                    'start_date' => 'required|date',
                    'end_date' => 'required|date|after_or_equal:start_date',
                    'link_event' => 'nullable|url|max:500',
                    'is_active' => 'boolean'
                ]);

                if ($validator->fails()) {
                    return response()
                        ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                        ->withHeaders([
                            'Content-Type' => 'application/json',
                        ])
                        ->setStatusCode(422);
                }

                $data = $request->only([
                    'name', 'description', 'start_date', 'end_date', 'link_event', 'is_active'
                ]);

                // Handle image upload
                if ($request->file('image')) {
                    $file = $request->file('image');
                    $path = public_path('information_events');
                    if (!File::exists($path)) {
                        File::makeDirectory($path, 0755, true);
                    }
                    $file_name = $file->getClientOriginalName();
                    $extension = explode('.', $file_name);
                    $name = time() . '_' . Str::random(10) . '.' . end($extension);
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);
                    $data['image'] = env("APP_URL")."information_events/".$name;
                }

                $data['created_by'] = $auth->username ?? 'system';
                $data['is_active'] = $request->get('is_active', true);

                $event = InformationEvent::create($data);

                return response()
                    ->json(['status' => 200, 'datas' => ["id" => $event->id], 'errors' => null])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(200);

            } catch (\Exception $e) {
                return response()
                    ->json(['status' => 500, 'datas' => null, 'errors' => ['message' => [$e->getMessage()]]])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(500);
            }
        } else {
            return $checkPermission;
        }
    }

    public function show(Request $request, $event_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'InformationEventsController', 'method_read');
        if ($checkPermission) {
            try {
                $event = InformationEvent::find($event_id);

                if (!$event) {
                    return response()
                        ->json(['status' => 422, 'datas' => null, 'errors' => ["id" => ["Event not found"]]])
                        ->withHeaders([
                            'Content-Type' => 'application/json',
                        ])
                        ->setStatusCode(422);
                }

                $eventData = [
                    'id' => $event->id,
                    'name' => $event->name,
                    'description' => $event->description,
                    'image' => $event->image,
                    'start_date' => $event->start_date,
                    'end_date' => $event->end_date,
                    'link_event' => $event->link_event,
                    'is_active' => $event->is_active,
                    'status' => $event->status,
                    'formatted_start_date' => $event->formatted_start_date,
                    'formatted_end_date' => $event->formatted_end_date,
                    'date_range' => $event->date_range,
                    'duration_in_days' => $event->duration_in_days,
                    'created_at' => $event->created_at,
                    'updated_at' => $event->updated_at
                ];

                return response()
                    ->json(['status' => 200, 'datas' => $eventData, 'errors' => null])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(200);

            } catch (\Exception $e) {
                return response()
                    ->json(['status' => 500, 'datas' => null, 'errors' => ['message' => [$e->getMessage()]]])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(500);
            }
        } else {
            return $checkPermission;
        }
    }

    public function update(Request $request, $event_id)
    {
        $auth = $request->auth;
        $checkPermission = $this->additional->checkPermission($request, 'InformationEventsController', 'method_update');
        if ($checkPermission) {
            try {
                $event = InformationEvent::find($event_id);

                if (!$event) {
                    return response()
                        ->json(['status' => 422, 'datas' => null, 'errors' => ["id" => ["Event not found"]]])
                        ->withHeaders([
                            'Content-Type' => 'application/json',
                        ])
                        ->setStatusCode(422);
                }

                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:255',
                    'description' => 'nullable|string',
                    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                    'start_date' => 'required|date',
                    'end_date' => 'required|date|after_or_equal:start_date',
                    'link_event' => 'nullable|url|max:500',
                    'is_active' => 'boolean'
                ]);

                if ($validator->fails()) {
                    return response()
                        ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                        ->withHeaders([
                            'Content-Type' => 'application/json',
                        ])
                        ->setStatusCode(422);
                }

                $data = $request->only([
                    'name', 'description', 'start_date', 'end_date', 'link_event', 'is_active'
                ]);

                // Handle image upload
                if ($request->file('image')) {
                    // Delete old image if exists
                    if ($event->image) {
                        $oldImagePath = str_replace(env("APP_URL"), public_path(), $event->image);
                        if (File::exists($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }

                    $file = $request->file('image');
                    $path = public_path('information_events');
                    if (!File::exists($path)) {
                        File::makeDirectory($path, 0755, true);
                    }
                    $file_name = $file->getClientOriginalName();
                    $extension = explode('.', $file_name);
                    $name = time() . '_' . Str::random(10) . '.' . end($extension);
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);
                    $data['image'] = env("APP_URL")."information_events/".$name;
                }

                $data['updated_by'] = $auth->username ?? 'system';

                $event->update($data);

                return response()
                    ->json(['status' => 200, 'datas' => ["id" => $event->id], 'errors' => null])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(200);

            } catch (\Exception $e) {
                return response()
                    ->json(['status' => 500, 'datas' => null, 'errors' => ['message' => [$e->getMessage()]]])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(500);
            }
        } else {
            return $checkPermission;
        }
    }

    public function destroy(Request $request, $event_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'InformationEventsController', 'method_delete');
        if ($checkPermission) {
            try {
                $event = InformationEvent::find($event_id);

                if (!$event) {
                    return response()
                        ->json(['status' => 422, 'datas' => null, 'errors' => ["id" => ["Event not found"]]])
                        ->withHeaders([
                            'Content-Type' => 'application/json',
                        ])
                        ->setStatusCode(422);
                }

                // Delete image if exists
                if ($event->image) {
                    $imagePath = str_replace(env("APP_URL"), public_path(), $event->image);
                    if (File::exists($imagePath)) {
                        unlink($imagePath);
                    }
                }

                $event->delete();

                return response()
                    ->json(['status' => 200, 'datas' => null, 'errors' => null])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(200);

            } catch (\Exception $e) {
                return response()
                    ->json(['status' => 500, 'datas' => null, 'errors' => ['message' => [$e->getMessage()]]])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(500);
            }
        } else {
            return $checkPermission;
        }
    }

    /**
     * Get public events for user interface
     */
    public function publicEvents(Request $request)
    {
        try {
            // Check if table exists first
            $tableExists = \Schema::hasTable('information_events');
            
            if (!$tableExists) {
                return response()->json([
                    'status' => 200,
                    'message' => 'Information events table not found',
                    'datas' => []
                ]);
            }

            $limit = $request->get('limit', 10);
            $status = $request->get('status', 'active');

            // Simple query without complex scopes
            $query = InformationEvent::where('is_active', true);

            // Basic date filtering
            $now = Carbon::now();
            switch ($status) {
                case 'upcoming':
                    $query->where('start_date', '>', $now);
                    break;
                case 'ongoing':
                    $query->where('start_date', '<=', $now)
                          ->where('end_date', '>=', $now);
                    break;
                case 'past':
                    $query->where('end_date', '<', $now);
                    break;
                default:
                    // Default to active events (upcoming + ongoing)
                    $query->where(function($q) use ($now) {
                        $q->where('start_date', '>', $now)
                          ->orWhere(function($subQ) use ($now) {
                              $subQ->where('start_date', '<=', $now)
                                   ->where('end_date', '>=', $now);
                          });
                    });
                    break;
            }

            $events = $query->orderBy('start_date', 'asc')
                           ->limit($limit)
                           ->get();

            // Simple data transformation
            $eventsData = $events->map(function ($event) {
                // Calculate status
                $now = Carbon::now();
                $status = 'past';
                if ($event->start_date > $now) {
                    $status = 'upcoming';
                } elseif ($event->start_date <= $now && $event->end_date >= $now) {
                    $status = 'ongoing';
                }

                // Format dates
                $startDate = $event->start_date ? $event->start_date->format('d M Y H:i') : null;
                $endDate = $event->end_date ? $event->end_date->format('d M Y H:i') : null;
                
                // Calculate date range
                $dateRange = null;
                if ($event->start_date && $event->end_date) {
                    $start = $event->start_date->format('d M Y');
                    $end = $event->end_date->format('d M Y');
                    $dateRange = ($start === $end) ? $start : $start . ' - ' . $end;
                }

                // Calculate duration
                $duration = 0;
                if ($event->start_date && $event->end_date) {
                    $duration = $event->start_date->diffInDays($event->end_date) + 1;
                }

                return [
                    'id' => $event->id,
                    'name' => $event->name,
                    'description' => $event->description,
                    'image' => $event->image,
                    'start_date' => $event->start_date,
                    'end_date' => $event->end_date,
                    'link_event' => $event->link_event,
                    'status' => $status,
                    'formatted_start_date' => $startDate,
                    'formatted_end_date' => $endDate,
                    'date_range' => $dateRange,
                    'duration_in_days' => $duration
                ];
            });

            return response()->json([
                'status' => 200,
                'message' => 'Public events retrieved successfully',
                'datas' => $eventsData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Internal server error',
                'errors' => ['message' => [$e->getMessage()]]
            ], 500);
        }
    }
}