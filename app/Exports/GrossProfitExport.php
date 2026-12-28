<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GrossProfitExport implements FromArray, WithHeadings
{
    protected array $rows;

    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }

    public function headings(): array
    {
        return [
            'Date',
            'Order Number',
            'Product Name',
            'Quantity',
            'Sales Amount (Excl. GST)',
            'Purchase Cost',
            'Gross Profit / Loss',
            'Status',
        ];
    }

    public function array(): array
    {
        return array_map(function ($row) {
            return [
                $row['date']->format('d-m-Y'),
                $row['order_number'],
                $row['product_name'],
                $row['quantity'],
                $row['sales'],
                $row['purchase_cost'] ?? 'Not Available',
                $row['gross_profit'] ?? 'Not Available',
                !$row['cost_available']
                    ? 'Cost Not Available'
                    : ($row['gross_profit'] >= 0 ? 'PROFIT' : 'LOSS'),
            ];
        }, $this->rows);
    }
}
