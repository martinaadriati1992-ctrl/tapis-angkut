<?php

namespace Tests\Unit;

use App\Support\DashboardCompanyPaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class DashboardCompanyPaginatorTest extends TestCase
{
    public function test_it_filters_companies_by_name_without_case_sensitivity(): void
    {
        $companies = new Collection([
            ['name' => 'PT Contoh Utama'],
            ['name' => 'CV Sinar Jaya'],
            ['name' => 'PT Contoh Selatan'],
        ]);
        $request = Request::create('/', 'GET', ['nama_perusahaan' => 'contoh']);

        $paginator = DashboardCompanyPaginator::paginate($companies, $request, 10);

        $this->assertSame(2, $paginator->total());
        $this->assertSame(
            ['PT Contoh Utama', 'PT Contoh Selatan'],
            array_column($paginator->items(), 'name')
        );
    }
}
