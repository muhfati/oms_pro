<?php

namespace App\View\Components;

use Illuminate\View\Component;
// use Illuminate\Support\Facades\DB; // Uncomment if you uncomment the DB queries

class ExpiredAccountsChart extends Component
{
    public $expiredLabels;
    public $expiredActiveAccountsData;
    public $expiredDemoAccountsData;
    public $primaryColor;
    public $secondaryColor;
    public $lightPrimaryColor; // This will now be a shade of green
    public $lightSecondaryColor; // This will be another shade of green

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Keeping original primary/secondary colors as they might be used elsewhere or by legend outlines
        $this->primaryColor = '#015dc4'; // Original Primary system color (blue)
        $this->secondaryColor = '#0be40b'; // Original Secondary system color (green)

        // Updated colors for the chart bars as requested: green and light green
        $this->lightPrimaryColor = '#0be40b'; // A strong green for one dataset
        $this->lightSecondaryColor = 'rgba(11, 228, 11, 0.5)'; // A lighter, semi-transparent green for the other dataset

        // --- Data Handling in the Component ---
        // Replace these with your actual database queries to fetch 12 months of data
        $this->expiredLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $this->expiredActiveAccountsData = [5, 7, 6, 8, 10, 9, 11, 12, 10, 13, 15, 14]; // Placeholder data
        $this->expiredDemoAccountsData = [15, 18, 17, 20, 22, 21, 25, 24, 23, 26, 28, 27]; // Placeholder data
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.expired-accounts-chart');
    }
}