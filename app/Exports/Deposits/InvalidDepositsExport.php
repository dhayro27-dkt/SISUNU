<?php

namespace App\Exports\Deposits;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class InvalidDepositsExport implements FromArray, WithHeadings, WithEvents, WithTitle
{
    protected $invalidDeposits;

    public function __construct(array $invalidDeposits)
    {
        $this->invalidDeposits = $invalidDeposits;
    }

    public function array(): array
    {
        return $this->invalidDeposits;
    }

    public function headings(): array
    {
        return [
            'CÓDIGO',
            'NÚMERO DOCUMENTO',
            'ENTIDAD DE PAGO',
            'NÚMERO DE CUENTA',
            'NÚMERO MOVIMIENTO',
            'FECHA PAGO',
            'MONTO DEPOSITADO',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Obtener el rango de datos (incluyendo el encabezado)
                $worksheet = $event->sheet->getDelegate();
                $worksheet->getStyle('A1:G1')->getFont()->setBold(true); // Negrita en los encabezados

                // Autoajustar todas las columnas de A a E
                foreach (range('A', 'G') as $column) {
                    $worksheet->getColumnDimension($column)->setAutoSize(true);
                }

                $worksheet->getStyle('A1:A' . $worksheet->getHighestRow())->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $worksheet->getStyle('B1:B' . $worksheet->getHighestRow())->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $worksheet->getStyle('E1:E' . $worksheet->getHighestRow())->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $worksheet->getStyle('F1:F' . $worksheet->getHighestRow())->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $worksheet->getStyle('G1:G' . $worksheet->getHighestRow())->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            },
        ];
    }

    public function title(): string
    {
        return 'DEPOSITOS NO VALIDADOS';
    }
}
