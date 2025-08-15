<?php

namespace App\View\Components;

use Illuminate\View\Component;

class PayrollTrendChart extends Component
{
    public $labels;
    public $totalPayrollData;
    public $advanceSalaryData;
    public $primaryColor;
    public $secondaryColor;
    public $gradientStartColorTotal;
    public $gradientEndColorTotal;
    public $gradientStartColorAdvance;
    public $gradientEndColorAdvance;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->primaryColor = '#015dc4'; // Blue for Total Payroll
        $this->secondaryColor = '#17a2b8'; // Cyan for Advance Salary

        // Gradient colors
        $this->gradientStartColorTotal = 'rgba(1, 93, 196, 0.3)';
        $this->gradientEndColorTotal = 'rgba(1, 93, 196, 0)';

        $this->gradientStartColorAdvance = 'rgba(23, 162, 184, 0.3)';
        $this->gradientEndColorAdvance = 'rgba(23, 162, 184, 0)';

        $this->labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        // Sample data for a full year (12 months)
        $this->totalPayrollData = [
            rand(50000000, 55000000), // Jan
            rand(51000000, 56000000), // Feb
            rand(52000000, 57000000), // Mar
            rand(53000000, 58000000), // Apr
            rand(54000000, 59000000), // May
            rand(55000000, 60000000), // Jun
            rand(56000000, 61000000), // Jul
            rand(57000000, 62000000), // Aug
            rand(58000000, 63000000), // Sep
            rand(59000000, 64000000), // Oct
            rand(60000000, 65000000), // Nov
            rand(61000000, 66000000)  // Dec
        ];

        $this->advanceSalaryData = [
            rand(1000000, 2000000), // Jan
            rand(800000, 1800000),  // Feb
            rand(1200000, 2200000), // Mar
            rand(1500000, 2500000), // Apr
            rand(900000, 1900000),  // May
            rand(700000, 1700000),  // Jun
            rand(1100000, 2100000), // Jul
            rand(1400000, 2400000), // Aug
            rand(850000, 1850000),  // Sep
            rand(650000, 1650000),  // Oct
            rand(1000000, 2000000), // Nov
            rand(1300000, 2300000)  // Dec
        ];
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.payroll-trend-chart');
    }
}