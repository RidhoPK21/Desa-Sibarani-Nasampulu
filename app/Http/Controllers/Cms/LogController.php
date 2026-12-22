<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\ActivityLogListRequest;
use App\Http\Requests\Api\V1\ListRequest;
use App\Models\ErrorLog;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class LogController extends Controller
{
    public function activity(ActivityLogListRequest $request): View
    {
        $items = Activity::query()
            ->with('causer:id,name')
            ->when($request->validated('log_name'), fn ($q, $v) => $q->where('log_name', $v))
            ->when($request->validated('dari'), fn ($q, $v) => $q->where('created_at', '>=', $v.' 00:00:00'))
            ->when($request->validated('sampai'), fn ($q, $v) => $q->where('created_at', '<=', $v.' 23:59:59'))
            ->latest('id')
            ->paginate($request->perPage())
            ->withQueryString();

        return view('cms.logs.activity', [
            'items' => $items,
            'logNames' => Activity::query()->distinct()->orderBy('log_name')->pluck('log_name'),
        ]);
    }

    public function errors(ListRequest $request): View
    {
        $items = ErrorLog::query()
            ->with('user:id,name')
            ->select(['id', 'method', 'url', 'status_code', 'exception', 'message', 'user_id', 'ip_address', 'created_at'])
            ->when($request->search(), fn ($q, $s) => $q->where(fn ($w) => $w->where('id', $s)->orWhere('message', 'like', "%{$s}%")))
            ->latest()
            ->paginate($request->perPage())
            ->withQueryString();

        return view('cms.logs.errors', compact('items'));
    }

    public function errorDetail(ErrorLog $errorLog): View
    {
        return view('cms.logs.error-detail', ['item' => $errorLog->load('user:id,name')]);
    }
}
