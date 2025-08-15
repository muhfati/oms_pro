<?php

namespace App\View\Components;

use Illuminate\View\Component;

class RecentOrdersTable extends Component
{
    public $recentOrders;
    public $statusColors;
    public $primaryColor; // For the icon and button

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->primaryColor = '#015dc4'; 

        $this->statusColors = [
            'pending' => 'bg-warning text-dark',     // Yellow for pending
            'processing' => 'bg-info text-dark',   // Light blue for processing
            'completed' => 'bg-success text-white',  // Green for completed
            'cancelled' => 'bg-danger text-white',   // Red for cancelled
        ];

        $this->recentOrders = [
            ['id' => 'ORD001', 'service' => 'Website Design', 'status' => 'completed'],
            ['id' => 'ORD002', 'service' => 'SEO Optimization', 'status' => 'pending'],
            ['id' => 'ORD003', 'service' => 'Social Media Mgmt', 'status' => 'processing'],
            ['id' => 'ORD004', 'service' => 'Content Writing', 'status' => 'cancelled'],
            ['id' => 'ORD005', 'service' => 'Email Marketing', 'status' => 'completed'],
            ['id' => 'ORD006', 'service' => 'Mobile App Dev', 'status' => 'pending'],
            ['id' => 'ORD007', 'service' => 'Cloud Hosting', 'status' => 'processing'],
            ['id' => 'ORD008', 'service' => 'Graphic Design', 'status' => 'completed'],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.recent-orders-table');
    }
}