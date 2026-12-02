<?php

namespace Database\Seeders;

use App\Models\AnnualReport;
use Illuminate\Database\Seeder;

class AnnualReportSeeder extends Seeder
{
    public function run(): void
    {
        AnnualReport::truncate();

        $reports = [
            [
                'title' => 'Annual Report 2022–23',
                'financial_year' => '2022–23',
                'reporting_year' => 2023,
                'file_path' => 'assets/documents/annual-reports/Conserve-India-Annual-Report-2022-23.pdf',
                'download_filename' => 'Conserve-India-Annual-Report-2022-23.pdf',
                'file_size' => '1.8 MB',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Annual Report 2021–22',
                'financial_year' => '2021–22',
                'reporting_year' => 2022,
                'file_path' => 'assets/documents/annual-reports/Conserve-India-Annual-Report-2021-22.pdf',
                'download_filename' => 'Conserve-India-Annual-Report-2021-22.pdf',
                'file_size' => '680 KB',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Annual Report 2020–21',
                'financial_year' => '2020–21',
                'reporting_year' => 2021,
                'file_path' => 'assets/documents/annual-reports/Conserve-India-Annual-Report-2020-21.pdf',
                'download_filename' => 'Conserve-India-Annual-Report-2020-21.pdf',
                'file_size' => '14.3 MB',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($reports as $report) {
            AnnualReport::create($report);
        }
    }
}
