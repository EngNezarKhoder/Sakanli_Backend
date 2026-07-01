<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Models\Photo;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class PropertyController extends Controller
{


    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = Property::with(['photos', 'services'])
            ->withCount([
                'favorites as is_favorite' => function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                }
            ])
            ->where('status', 'approved');

        // filter: property_type
        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        // filter: ownership_type
        if ($request->filled('ownership_type')) {

            if ($request->ownership_type === 'أخرى') {
                $query->whereNotIn('ownership_type', [
                    'طابو أخضر',
                    'حكم محكمة'
                ]);
            } else {
                $query->where('ownership_type', $request->ownership_type);
            }
        }

        // search by city name only
        if ($request->filled('search')) {
            $query->where('city', 'LIKE', '%' . $request->search . '%');
        }

        $properties = $query->latest()->get();

        return response()->json($properties, 200);
    }

    public function store(StorePropertyRequest $request)
    {
        DB::beginTransaction();

        try {
            $property = Property::create([
                ...$request->validated(),
                'user_id' => Auth::id(),
            ]);

            // SERVICES
            if ($request->filled('services')) {
                foreach ($request->services as $service) {
                    $property->services()->create([
                        'type' => $service['type'],
                        'price' => $service['price'],
                        'is_active' => true,
                    ]);
                }
            }

            // PHOTOS
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $index => $file) {
                    $path = $file->store('properties', 'public');

                    $property->photos()->create([
                        'path' => $path,
                        'is_main' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Property created successfully',
                'data' => $property->load(['services', 'photos'])
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdatePropertyRequest $request, $id)
    {
        $property = Property::with(['photos', 'services'])
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$property) {
            return response()->json([
                'message' => 'العقار غير موجود'
            ], 404);
        }

        DB::beginTransaction();

        try {

            // UPDATE BASIC DATA
            $property->update([
                'property_type' => $request->property_type,
                'user_role' => $request->user_role,
                'notes' => $request->notes,
                'area' => $request->area,
                'facade' => $request->facade,
                'ownership_type' => $request->ownership_type,
                'bedrooms' => $request->bedrooms ?? 0,
                'bathrooms' => $request->bathrooms ?? 0,
                'toilets' => $request->toilets ?? 0,
                'property_age' => $request->property_age,
                'lat' => $request->lat,
                'lng' => $request->lng,
                'city' => $request->city,
                'area_name' => $request->area_name,
                'street' => $request->street,
                'building' => $request->building,
                'floor' => $request->floor,
                'property_number' => $request->property_number,
                'phone' => $request->phone,
                'whatsapp' => $request->whatsapp,
            ]);

            // SERVICES (REPLACE ALL)
            $property->services()->delete();

            if ($request->filled('services')) {
                foreach ($request->services as $service) {
                    $property->services()->create([
                        'type' => $service['type'],
                        'price' => $service['price'],
                        'is_active' => true,
                    ]);
                }
            }

            // DELETE OLD IMAGES (OPTIONAL FROM REQUEST)
            if ($request->filled('deleted_images')) {
                $photos = Photo::whereIn('id', $request->deleted_images)
                    ->where('property_id', $property->id)
                    ->get();

                foreach ($photos as $photo) {
                    Storage::disk('public')->delete($photo->path);
                    $photo->delete();
                }
            }

            // ADD NEW IMAGES
            if ($request->hasFile('photos')) {

                $currentCount = $property->photos()->count();

                foreach ($request->file('photos') as $index => $file) {
                    $path = $file->store('properties', 'public');

                    $property->photos()->create([
                        'path' => $path,
                        'is_main' => false,
                        'sort_order' => $currentCount + $index,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'تم تعديل العقار بنجاح',
                'status' => 'done',
                'data' => $property->fresh()->load(['photos', 'services'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $property = Property::with(['photos', 'services', 'user'])
            ->where('status', 'approved')
            ->findOrFail($id);

        Property::where('id', $id)->increment('num_of_views');

        return response()->json($property, 200);
    }

    public function destroy(string $id)
    {
        $property = Property::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$property) {
            return response()->json([
                'message' => 'العقار غير موجود أو لا تملك صلاحية حذفه'
            ], 403);
        }

        // delete images from storage
        foreach ($property->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }

        $property->delete();

        return response()->json([
            'message' => 'تم حذف العقار بنجاح'
        ]);
    }

    public function myProperties()
    {
        return response()->json(
            Property::with(['photos', 'services'])
                ->where('user_id', Auth::id())
                ->get()
        );
    }

    public function mapProperties(Request $request)
    {
        $request->validate([
            'city'          => 'required|string',
            'service_type'  => 'required|string',
            'property_type'  => 'nullable|string',
            'ownership_type' => 'nullable|in:طابو اخضر,حكم محكمة,اخرى',
        ]);

        $query = Property::with(['photos', 'services'])
            ->where('status', 'approved')
            ->where('city', $request->city);

        $query->when(
            $request->filled('property_type'),
            fn($q) => $q->where('property_type', $request->property_type)
        );

        $query->when(
            $request->filled('ownership_type'),
            function ($q) use ($request) {
                if ($request->ownership_type === 'اخرى') {
                    $q->whereNotIn('ownership_type', ['طابو اخضر', 'حكم محكمة']);
                } else {
                    $q->where('ownership_type', $request->ownership_type);
                }
            }
        );

        $query->whereHas('services', function ($sub) use ($request) {
            if ($request->service_type !== 'الكل') {
                $sub->where('type', $request->service_type);
            }

            if ($request->filled('price_min')) {
                $sub->where('price', '>=', $request->price_min);
            }
            if ($request->filled('price_max')) {
                $sub->where('price', '<=', $request->price_max);
            }
        });

        $properties = $query->latest()->get();

        return response()->json([
            'count' => $properties->count(),
            'data'  => $properties,
        ]);
    }
}
