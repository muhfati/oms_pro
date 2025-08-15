<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserAcquisitionsChart extends Component
{
    public $labels; // Array of months
    public $newUsersData; // Array of new user counts per month
    public $returningUsersData; // Array of returning user counts per month
    public $primaryColor;
    public $secondaryColor;
    public $lightPrimaryColor; // Will be a shade of blue for New Users
    public $lightSecondaryColor; // Will be a lighter shade of blue for Returning Users

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Keeping original primary/secondary colors for general use if needed,
        // but customizing lightPrimaryColor/lightSecondaryColor for the chart bars.
        $this->primaryColor = '#015dc4'; // System Primary Color (blue)
        $this->secondaryColor = '#0be40b'; // System Secondary Color (green)

        // Updated colors for the chart bars as requested: blue and light blue
        $this->lightPrimaryColor = 'rgba(1, 93, 196, 0.7)'; // A slightly transparent blue for New Users
        $this->lightSecondaryColor = 'rgba(1, 93, 196, 0.4)'; // A lighter, more transparent blue for Returning Users

        // Sample data approximated from your image and extended for the full year
        $this->labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $this->newUsersData = [120, 150, 180, 210, 240, 260, 290, 310, 300, 320, 350, 380]; // Extended 'New Users' values
        $this->returningUsersData = [80, 90, 100, 110, 120, 130, 140, 150, 160, 170, 180, 190]; // Extended 'Returning Users' values
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.user-acquisitions-chart');
    }
}