<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\User;


class DashBoardController extends Controller
{
    public function getPropertyStats()
    {
        $stats = Property::selectRaw("
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft
        ")->first();

        $admin = User::where('role', 'admin')->first();

        return response()->json([
            'pending' => (int) $stats->pending,
            'approved' => (int) $stats->approved,
            'draft' => (int) $stats->draft,
            'admin_email' => $admin?->email,
        ]);
    }

    public function getPropertyStatsDash()
    {
        $stats = Property::selectRaw("
                COUNT(*) as total_properties,
                SUM(status = 'pending') as pending,
                SUM(status = 'approved') as approved,
                SUM(status = 'draft') as draft,
                SUM(num_of_views) as total_views
            ")
            ->first();

        $recentPending = Property::with([
            'user:id,name',
            'services:id,property_id,type,price,is_active'
        ])
            ->latest()
            ->get()
            ->map(function ($property) {

                $service = $property->services
                    ->where('is_active', true)
                    ->first();

                return [
                    'id' => $property->id,
                    'owner_name' => $property->user?->name,
                    'property_type' => $property->property_type,
                    'city' => $property->city,
                    'area_name' => $property->area_name,
                    'status' => $property->status,
                    'views' => $property->num_of_views,
                    'price' => $service?->price,
                    'service_type' => $service?->type,
                    'created_at' => $property->created_at->format('Y-m-d H:i'),
                    'area' => $property->area,
                    'phone' => $property->phone,
                    'bedrooms' => $property->bedrooms,
                ];
            });

        return response()->json([
            'success' => true,

            'statistics' => [
                'all' => (int) $stats->total_properties,
                'pending' => (int) $stats->pending,
                'approved' => (int) $stats->approved,
                'draft' => (int) $stats->draft,
                'views' => (int) $stats->total_views,
            ],

            'recent_pending' => $recentPending,
        ]);
    }

    public function approveProperty($id)
    {
        $property = Property::find($id);

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'Property not found'
            ], 404);
        }

        $property->status = 'approved';
        $property->save();

        return response()->json([
            'success' => true,
            'message' => 'Property approved successfully',
            'data' => $property
        ]);
    }

    public function rejectProperty($id)
    {
        $property = Property::find($id);

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'Property not found'
            ], 404);
        }

        $property->status = 'draft';
        $property->save();

        return response()->json([
            'success' => true,
            'message' => 'Property rejected successfully',
            'data' => $property
        ]);
    }
}
