<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with('village')->latest();
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }
        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($builder) use ($search) {
                $builder->where('reference', 'like', '%'.$search.'%')
                    ->orWhere('service', 'like', '%'.$search.'%')
                    ->orWhereHas('village', function ($villageQuery) use ($search) {
                        $villageQuery->where('name', 'like', '%'.$search.'%');
                    });
            });
        }

        return ApplicationResource::collection($query->paginate(15));
    }

    public function show(Request $request, Application $application)
    {
        return new ApplicationResource($application->load('village'));
    }

    public function downloadDocument(Request $request, Application $application)
    {
        abort_unless($application->document_path && Storage::exists($application->document_path), 404);

        return Storage::download($application->document_path);
    }
}
