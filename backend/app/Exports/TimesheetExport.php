<?php

namespace App\Exports;

use App\Models\Project;
use App\Models\TimesheetEntry; // <-- Added this
use App\Models\WorkPackage;     // <-- Added this
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TimesheetExport implements FromArray, WithEvents, WithStyles
{
    
    protected Project $project;
    protected CarbonPeriod $period;
    protected int $totalDays;
    protected $workPackages;
    protected $timesheetEntries;
    protected $personSignature;
    protected $supervisorSignature;
    protected string $personName; 

    public function __construct(array $data)
    {
        // --- NEW CONSTRUCTOR LOGIC ---
        $personName = $data['person_name'];
        $month = $data['month'];
        $year = $data['year'];
        $projectId = $data['project_id'];
        
        $this->project = Project::findOrFail($projectId);
        
        $this->personName = $personName;

        // 1. Find the primary project this person is on to get header info
        // This assumes the person's name is tied to one main project for details like Grant Number.
        $this->project = Project::where('person_name', $personName)->firstOrFail();

        // 2. Define the specific month's date range for the report
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $this->period = CarbonPeriod::create($startDate, $endDate);
        $this->totalDays = $startDate->diffInDays($endDate) + 1;

        // 3. Get all Work Packages for this project
        $this->workPackages = $this->project->workPackages()->orderBy('code', 'asc')->get();

        // 4. Get only the timesheet entries for THIS person in THIS month
        $this->timesheetEntries = TimesheetEntry::where('project_id', $this->project->id)
            ->whereBetween('work_date', [$startDate, $endDate])
            ->get();
            
        // 5. Get signatures (this logic remains the same, assuming signatures are per-project)
        $signatures = $this->project->signatures;
        $this->personSignature = $signatures->where('signer_role', '!=', 'supervisor')->first();
        $this->supervisorSignature = $signatures->where('signer_role', 'supervisor')->first();
    }

    public function array(): array
    {
        // --- THIS METHOD'S LOGIC IS PRESERVED ---
        // It now uses the data fetched from our new constructor.
        $hoursGrid = [];
        foreach ($this->timesheetEntries as $entry) {
            $dateKey = Carbon::parse($entry->work_date)->format('Y-m-d');
            $hoursGrid[$entry->work_package_id][$dateKey] = $entry->hours;
        }

        $data = [];
        // The header can now use the specific person's name
        $data[] = ['TIME RECORDING'];
        $data[] = ['Title of the Action (Acronym)', $this->project->title];
        $data[] = ['Beneficiary’s / third party’s name', $this->project->beneficiary];
        $data[] = ['Name of the person', $this->personName]; // Use the dynamic person name
        
        $dayHeaders = ['DAY'];
        for ($i = 1; $i <= $this->totalDays; $i++) { $dayHeaders[] = $i; }
        $dayHeaders[] = 'Total Σ';
        $data[] = $dayHeaders;

        $weekdayHeaders = ['Reference'];
        foreach ($this->period as $date) { $weekdayHeaders[] = $date->format('D')[0]; }
        $weekdayHeaders[] = '';
        $data[] = $weekdayHeaders;

        $startDataRow = 7;
        $lastDayColumnLetter = Coordinate::stringFromColumnIndex(1 + $this->totalDays);
        foreach ($this->workPackages as $wp) {
            $currentExcelRow = count($data) + 1;
            $rowData = [$wp->code . ': ' . $wp->description];
            foreach ($this->period as $date) {
                $dateKey = $date->format('Y-m-d');
                $rowData[] = $hoursGrid[$wp->id][$dateKey] ?? null;
            }
            $rowData[] = "=SUM(B{$currentExcelRow}:{$lastDayColumnLetter}{$currentExcelRow})";
            $data[] = $rowData;
        }
        $lastWPRow = count($data);

        $totalsRow = ['Total Σ'];
        for ($i = 1; $i <= $this->totalDays; $i++) {
            $colLetter = Coordinate::stringFromColumnIndex(1 + $i);
            $totalsRow[] = "=SUM({$colLetter}{$startDataRow}:{$colLetter}{$lastWPRow})";
        }
        $totalColumnLetter = Coordinate::stringFromColumnIndex(1 + $this->totalDays + 1);
        $totalsRow[] = "=SUM({$totalColumnLetter}{$startDataRow}:{$totalColumnLetter}{$lastWPRow})";
        $data[] = $totalsRow;
        
        for ($i=0; $i<6; $i++) { $data[] = []; }

        return $data;
    }

    public function registerEvents(): array
    {
        // --- THIS METHOD IS PRESERVED UNCHANGED ---
        // All of your excellent formatting logic is kept exactly as it was.
        // It dynamically adjusts to the number of days, which is perfect.
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $lastTotalColumnIndex = 1 + $this->totalDays + 1;
                $lastTotalColumnLetter = Coordinate::stringFromColumnIndex($lastTotalColumnIndex);
                
                $rightLabelColIndex = max(2, $lastTotalColumnIndex - 10);
                $rightLabelColLetter = Coordinate::stringFromColumnIndex($rightLabelColIndex);
                $leftMergeEndLetter = Coordinate::stringFromColumnIndex($rightLabelColIndex - 1);

                $sheet->mergeCells("A1:{$leftMergeEndLetter}1");
                $sheet->mergeCells("{$rightLabelColLetter}1:{$lastTotalColumnLetter}1");
                // The month header is now dynamic based on the user's selection
                $sheet->getCell("{$rightLabelColLetter}1")->setValue($this->period->getStartDate()->format('F Y'));
                
                $sheet->mergeCells("B2:{$lastTotalColumnLetter}2");
                
                $sheet->mergeCells("B3:{$leftMergeEndLetter}3");
                $sheet->mergeCells("{$rightLabelColLetter}3:{$lastTotalColumnLetter}3");
                $sheet->getCell("{$rightLabelColLetter}3")->setValue("Grant Agreement Number: " . "'" . $this->project->grant_number);
                
                $sheet->mergeCells("B4:{$leftMergeEndLetter}4");
                $sheet->mergeCells("{$rightLabelColLetter}4:{$lastTotalColumnLetter}4");
                
                $personnelType = $this->personSignature ? $this->personSignature->signer_role : '';
                $sheet->getCell("{$rightLabelColLetter}4")->setValue("Type of personnel: " . $personnelType);

                $lastDataRow = 6 + $this->workPackages->count() + 1;
                $startSigRow = $lastDataRow + 6;
                $sheet->mergeCells("B{$startSigRow}:M" . ($startSigRow + 2));
                $sheet->mergeCells("W{$startSigRow}:AH" . ($startSigRow + 2));

                $headerStyle = ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D8348']], 'alignment' => ['vertical' => Alignment::VERTICAL_CENTER]];
                $infoBlockStyle = ['fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FCF3CF']], 'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'horizontal' => Alignment::HORIZONTAL_LEFT, 'wrapText' => false]];
                $yellowBoxStyle = ['fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FCF3CF']], 'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]];
                $allBorders = ['borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]];
                $boldFont = ['font' => ['bold' => true]];

                $sheet->getStyle("A1:{$lastTotalColumnLetter}1")->applyFromArray($headerStyle);
                $sheet->getStyle("A2:{$lastTotalColumnLetter}4")->applyFromArray($infoBlockStyle);
                $sheet->getStyle("A2:A4")->getFont()->setBold(true);
                $sheet->getStyle("{$rightLabelColLetter}1")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("{$rightLabelColLetter}3")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("{$rightLabelColLetter}4")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $lastGridRow = 6 + $this->workPackages->count() + 1;
                $sheet->getStyle("A7:{$lastTotalColumnLetter}{$lastGridRow}")->applyFromArray($allBorders);
                $sheet->getStyle("A7:A{$lastGridRow}")->getFont()->setBold(true);
                
                $sheet->getStyle("A7:A{$lastGridRow}")->getAlignment()
                    ->setWrapText(true)
                    ->setVertical(Alignment::VERTICAL_TOP);

                $sheet->getStyle("A{$lastGridRow}:{$lastTotalColumnLetter}{$lastGridRow}")->applyFromArray($boldFont);
                $sheet->getStyle("B5:{$lastTotalColumnLetter}{$lastGridRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A5:A6")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $currentDayIndex = 1;
                foreach ($this->period as $date) {
                    if ($date->isWeekend()) {
                        $colLetter = Coordinate::stringFromColumnIndex(1 + $currentDayIndex);
                        $sheet->getStyle("{$colLetter}5:{$colLetter}{$lastGridRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('EAEAEA');
                    }
                    $currentDayIndex++;
                }
                
                $sheet->getStyle("B{$startSigRow}:M" . ($startSigRow + 2))->applyFromArray($yellowBoxStyle)->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_TOP)->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle("W{$startSigRow}:AH" . ($startSigRow + 2))->applyFromArray($yellowBoxStyle)->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_TOP)->setHorizontal(Alignment::HORIZONTAL_LEFT);
                
                $personName = $this->personSignature ? $this->personSignature->signer_name : '';
                $personDate = ($this->personSignature && $this->personSignature->signature_date) ? Carbon::parse($this->personSignature->signature_date)->format('d/m/Y') : '';
                $supervisorName = $this->supervisorSignature ? $this->supervisorSignature->signer_name : '';
                $supervisorDate = ($this->supervisorSignature && $this->supervisorSignature->signature_date) ? Carbon::parse($this->supervisorSignature->signature_date)->format('d/m/Y') : '';
                
                $leftBoxContent = "Signed (Name of the person): {$personName}\n\nDate: {$personDate}\n\nSignature:";
                $rightBoxContent = "Signed (Name of the supervisor): {$supervisorName}\n\nDate: {$supervisorDate}\n\nSignature:";

                $sheet->getCell("B{$startSigRow}")->setValue($leftBoxContent);
                $sheet->getCell("W{$startSigRow}")->setValue($rightBoxContent);

                $sheet->getColumnDimension('A')->setWidth(45);
                for ($i = 1; $i <= $this->totalDays; $i++) {
                     $colLetter = Coordinate::stringFromColumnIndex(1 + $i);
                     $sheet->getColumnDimension($colLetter)->setWidth(4);
                }
                $sheet->getColumnDimension($lastTotalColumnLetter)->setWidth(8);
            },
        ];
    }
    public function styles(Worksheet $sheet) { return []; }
}