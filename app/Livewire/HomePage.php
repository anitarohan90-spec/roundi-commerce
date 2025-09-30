<?php

namespace App\Livewire;

use App\Models\BackgroundColor;
use App\Models\Category;
use App\Models\Header;
use App\Models\MarqueeMessage;
use App\Models\Product;
use App\Models\SiteFooter;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class HomePage extends Component
{
    use WithPagination;

    public $selectedCategory = null;
    public $searchTerm = '';
    public $categories;
    public $store;

    // Cached theme
    public ?BackgroundColor $background = null;
    public ?Header $header = null;
    public ?SiteFooter $footer = null;

    // Marquee
    public $marqueeMessages;

    protected $queryString = [
        'selectedCategory' => ['except' => null, 'as' => 'category'],
        'searchTerm'       => ['except' => '', 'as' => 'search'],
    ];

    public function mount(): void
    {
        $this->loadTheme();
        $this->loadCategories();
        $this->loadStoreInfo();
        $this->loadMarquee();
    }

    /**
     * 🎨 Load theme (cached by admin refresh)
     */
    protected function loadTheme(): void
    {
        $this->background = Cache::get('background_theme', BackgroundColor::latest()->first());
        $this->header     = Cache::get('header_theme', Header::latest()->first());
        $this->footer     = Cache::get('footer_theme', SiteFooter::latest()->first());
    }

    /**
     * 📂 Load categories
     */
    protected function loadCategories(): void
    {
        $this->categories = Cache::get('categories', function () {
            return Category::query()
                ->whereHas('products')
                ->get(['id', 'name', 'slug'])
                ->unique('slug')
                ->values();
        });
    }

    /**
     * 🛍️ Store info (static for now)
     */
    protected function loadStoreInfo(): void
    {
        $this->store = (object) [
            'name'          => 'Burner Supply',
            'description'   => 'Discover high-quality supplies and equipment from Burner Supply!',
            'website'       => 'https://burnersupply.com',
            'phone'         => '+1 (555) 123-4567',
            'address'       => '123 Industrial Ave, Supply City, SC 29401',
            'weekday_hours' => '8:00 AM - 6:00 PM',
            'weekend_hours' => '9:00 AM - 4:00 PM',
            'logo_url'      => null,
            'banner_url'    => null,
        ];
    }

    /**
     * 📰 Marquee messages
     */
    public function loadMarquee(): void
    {
        $this->marqueeMessages = Cache::get('marquee_messages', MarqueeMessage::latest()->take(5)->get());
    }

    /**
     * 🔎 Filters
     */
    public function setCategory($slug): void
    {
        $this->selectedCategory = $slug;
        $this->resetPage();
    }

    public function search(): void
    {
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->searchTerm = '';
        $this->resetPage();
    }

    /**
     * 🎨 Render
     */
    public function render()
    {
        $query = Product::query()->with('category');

        if (!empty($this->searchTerm)) {
            $searchTerm = '%' . $this->searchTerm . '%';
            $query->where(fn($q) => $q
                ->where('name', 'LIKE', $searchTerm)
                ->orWhere('description', 'LIKE', $searchTerm));
        }

        if ($this->selectedCategory) {
            $products = $query
                ->whereHas('category', fn($q) => $q->where('slug', $this->selectedCategory))
                ->latest('updated_at')
                ->paginate(12);

            $activeCategoryName = $this->categories->firstWhere('slug', $this->selectedCategory)->name ?? 'Products';

            return view('livewire.home-page', [
                'products'              => $products,
                'allProductsByCategory' => null,
                'activeCategoryName'    => $activeCategoryName,
                'background'            => $this->background,
                'header'                => $this->header,
                'footer'                => $this->footer,
                'marqueeMessages'       => $this->marqueeMessages,
            ]);
        }

        // 🗂️ All categories
        $allProductsByCategory = Category::query()
            ->whereHas('products', function ($q) {
                if (!empty($this->searchTerm)) {
                    $q->where('name', 'LIKE', '%' . $this->searchTerm . '%')
                      ->orWhere('description', 'LIKE', '%' . $this->searchTerm . '%');
                }
            })
            ->with(['products' => function ($q) {
                if (!empty($this->searchTerm)) {
                    $q->where('name', 'LIKE', '%' . $this->searchTerm . '%')
                      ->orWhere('description', 'LIKE', '%' . $this->searchTerm . '%');
                }
                $q->select('id', 'category_id', 'name', 'unit_price', 'image');
            }])
            ->get(['id', 'name', 'slug']);

        return view('livewire.home-page', [
            'products'              => null,
            'allProductsByCategory' => $allProductsByCategory,
            'activeCategoryName'    => 'All Products',
            'background'            => $this->background,
            'header'                => $this->header,
            'footer'                => $this->footer,
            'marqueeMessages'       => $this->marqueeMessages,
        ]);
    }
}
