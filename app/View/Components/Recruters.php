<?php

namespace App\View\Components;

use App\Models\Recruiter;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Recruters extends Component
{
    public $recruiters;

    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $heading = 'Our Alumni Work Here',
        public ?string $subtitle = null,
        public int $rows = 3,
        public ?int $limit = null,
        $recruiters = null,
    ) {
        if ($recruiters !== null) {
            $this->recruiters = $recruiters;
            return;
        }

        $query = Recruiter::query();

        if ($this->limit !== null && $this->limit > 0) {
            $query->limit($this->limit);
        }

        $this->recruiters = $query->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.recruters');
    }
}
