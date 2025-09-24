<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Record;
use Inertia\Inertia;
use Inertia\Response;

class RecordController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Record::query();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('created_from')) {
            $query->whereDate('created_at', '>=', $request->date('created_from'));
        }

        if ($request->filled('created_to')) {
            $query->whereDate('created_at', '<=', $request->date('created_to'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('okpo', 'like', "%{$search}%");
            });
        }

        $records = $query->latest()->paginate(25)->withQueryString();

        return Inertia::render('Records/Index', [
            'records' => $records,
            'filters' => $request->only(['status','created_from','created_to','search']),
        ]);
    }
}
