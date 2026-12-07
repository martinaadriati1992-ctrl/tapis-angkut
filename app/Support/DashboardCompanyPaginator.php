<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DashboardCompanyPaginator
{
    public static function paginate(Collection $companies, Request $request, int $perPage = 5): LengthAwarePaginator
    {
        $search = trim((string) $request->query('nama_perusahaan', ''));
        if ($search !== '') {
            $companies = $companies->filter(function (array $company) use ($search) {
                return Str::contains((string) ($company['name'] ?? ''), $search, true);
            })->values();
        }

        $page = LengthAwarePaginator::resolveCurrentPage('page');

        return new LengthAwarePaginator(
            $companies->forPage($page, $perPage),
            $companies->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );
    }
}
