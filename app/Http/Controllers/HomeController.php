<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Throwable;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = collect();
        $announcements = collect();

        try {
            $query = Vehicle::query();

            if ($request->filled('type')) {
                $query->where('type', $request->string('type'));
            }

            if ($request->filled('q')) {
                $keyword = '%' . $request->string('q')->trim() . '%';
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', $keyword)
                      ->orWhere('brand', 'like', $keyword)
                      ->orWhere('description', 'like', $keyword);
                });
            }

            $vehicles = $query->latest()->get();

            $announcements = Announcement::query()
                ->where('is_active', true)
                ->latest('published_at')
                ->take(4)
                ->get();
        } catch (Throwable) {
            // SystemHealthService will automatically surface the database alert banner
        }

        return view('home', compact('vehicles', 'announcements'));
    }

    public function showVehicle(Vehicle $vehicle)
    {
        return view('vehicles.show', compact('vehicle'));
    }

    public function announcements()
    {
        $announcements = Announcement::query()
            ->where('is_active', true)
            ->latest('published_at')
            ->paginate(9);

        return view('announcements.index', compact('announcements'));
    }
}
