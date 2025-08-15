<?php

namespace App\View\Components;

use Illuminate\View\Component;

class TopServicesTable extends Component
{
    public $topServices;
    public $primaryColor;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->primaryColor = '#015dc4'; // System Primary Color

        $this->topServices = [
            // All Service
            ['category' => 'ALL SERVICE', 'customers' => 1250],

            // Single Services
            ['category' => 'SINGLE SERVICE (HR)', 'customers' => 350],
            ['category' => 'SINGLE SERVICE (Assets)', 'customers' => 280],
            ['category' => 'SINGLE SERVICE (Projects)', 'customers' => 440],

            // Double Services
            ['category' => 'DOUBLE SERVICE (Assets + Project)', 'customers' => 150],
            ['category' => 'DOUBLE SERVICE (Project + HR)', 'customers' => 90],
            ['category' => 'DOUBLE SERVICE (HR + Assets)', 'customers' => 75],
        ];

        // Sort services by customers in descending order 
        usort($this->topServices, function($a, $b) {
            return $b['customers'] <=> $a['customers'];
        });
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.top-services-table');
    }
}