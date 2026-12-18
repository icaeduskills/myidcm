<?php

namespace App\View\Components;

use App\Models\Placement as PlacementModel;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Placement extends Component
{
    public $placements;

    /**
     * Create a new component instance.
     */
    public function __construct(
        public ?int $course = null,
        public ?int $institute = null,
        public int $limit = 1000,
        public ?string $heading = null,
        public string $headingPrefix = 'Meet Our',
        public string $headingHighlight = 'Career Achievers',
        public string $subtitle = 'Meet IDCM alumni building careers as digital marketing executives, SEO specialists, social media managers, PPC analysts, and content creators across industries.',
        public string $ctaText = 'View More Placements',
        public string $ctaUrl = 'https://www.myidcm.com/placement-details',
        public bool $showCta = true,
        $placements = null,
    ) {
        if ($placements !== null) {
            $this->placements = $placements;
            return;
        }

        $query = PlacementModel::where('status', '1');

        if ($this->course !== null) {
            $query->where('course_id', $this->course);
        }

        if ($this->institute !== null) {
            $query->where('institute_id', $this->institute);
        }

        $this->placements = $query->inRandomOrder()->limit($this->limit)->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.placement');
    }
}
