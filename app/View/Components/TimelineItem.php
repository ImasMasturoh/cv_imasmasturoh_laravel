<?php

namespace App\View\Components;

use Illuminate\View\Component;

class TimelineItem extends Component
{
    public $title;
    public $subtitle;
    public $date;

    /**
     * 
     *
     * @return void
     */
    public function __construct($title, $subtitle, $date)
    {
        $this->title = $title;
        $this->subtitle = $subtitle;
        $this->date = $date;
    }

    /**
     * 
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.timeline-item');
    }
}