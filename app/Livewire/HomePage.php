<?php

namespace App\Livewire;

use App\Models\BackgroundColor;
use App\Models\Category;
use App\Models\Header;
use App\Models\MarqueeMessage;
use App\Models\Product;
use App\Models\Shop;
use App\Models\SiteFooter;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class HomePage extends Component
{
    use WithPagination;

    // If a Shop model is passed, Livewire will hydrate it.
    public ?Shop $shop = null;



    public ?BackgroundColor $background = null;
    public ?Header $header = null;
    public ?SiteFooter $footer = null;

    public $categories;
    public $store;
    public $marqueeMessages;

    public $selectedCategory = null;
    public $searchTerm = '';

    protected $queryString = [
        'selectedCategory' => ['except' => null, 'as' => 'category'],
        'searchTerm'       => ['except' => '', 'as' => 'search'],
    ];

    /**
     * $shop will be null on the global homepage, or a Shop instance for /shop/{slug}
     */
    public function mount($shop = null)
    {
        $this->shop = $shop ?? Filament::getTenant();

        // In case Livewire serializes and passes an ID or slug, ensure we have a Shop model.
        if ($shop && ! $shop instanceof Shop) {
            $shop = Shop::where('id', $shop)
                ->orWhere('slug', $shop)
                ->first();
        }

        $this->shop = $shop;

        $this->loadTheme();
        $this->loadCategories();
        $this->loadStoreInfo();
        $this->loadMarquee();
    }

    protected function loadTheme(): void
    {
        if ($this->shop) {
            // If you have relations for theme on Shop, eager them or fallback
            $this->background = $this->shop->backgroundTheme ?? BackgroundColor::latest()->first();
            $this->header     = $this->shop->headerTheme ?? Header::latest()->first();
            $this->footer     = $this->shop->footerTheme ?? SiteFooter::latest()->first();
        } else {
            $this->background = Cache::get('background_theme', BackgroundColor::latest()->first());
            $this->header     = Cache::get('header_theme', Header::latest()->first());
            $this->footer     = Cache::get('footer_theme', SiteFooter::latest()->first());
        }
    }

    protected function loadStoreInfo(): void
    {
        if ($this->shop) {
            $this->store = (object) [
                'name'          => $this->shop->name,
                'description'   => $this->shop->description ?? "Welcome to {$this->shop->name}",
                'website'       => $this->shop->website ?? null,
                'phone'         => $this->shop->phone ?? null,
                'address'       => $this->shop->address ?? null,
                'weekday_hours' => $this->shop->weekday_hours ?? null,
                'weekend_hours' => $this->shop->weekend_hours ?? null,
                'logo_url'      => $this->shop->logo_url ?? null,
                'banner_url'    => $this->shop->banner_url ?? null,
            ];
        } else {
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
    }

    protected function loadCategories(): void
    {
        $this->categories = Category::query()
            ->when($this->shop, fn($q) => $q->where('shop_id', $this->shop->id))
            ->get(['id', 'name', 'slug'])
            ->unique('slug')
            ->values();
    }

    protected function loadMarquee(): void
    {
        $this->marqueeMessages = MarqueeMessage::query()
            ->when($this->shop, fn($q) => $q->where('shop_id', $this->shop->id))
            ->take(5)
            ->get();
    }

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

    public function render()
    {
        $query = Product::query()
            ->withoutGlobalScopes()
            ->with(['category', 'media'])
            ->when($this->shop, fn($q) => $q->where('shop_id', $this->shop->id));

        if (!empty($this->searchTerm)) {
            $searchTerm = '%' . $this->searchTerm . '%';
            $query->where(fn($q) =>
                $q->where('name', 'LIKE', $searchTerm)
                  ->orWhere('description', 'LIKE', $searchTerm)
            );
        }

        // Query featured products live from database when admin toggles is_featured
        $featuredProducts = Product::query()
            ->withoutGlobalScopes()
            ->with(['category', 'media'])
            ->where('is_featured', true)
            ->when($this->shop, fn($q) => $q->where('shop_id', $this->shop->id))
            ->latest('updated_at')
            ->take(3)
            ->get();

        if ($this->selectedCategory) {
            $products = $query
                ->whereHas('category', fn($q) => $q->where('slug', $this->selectedCategory))
                ->latest('created_at')
                ->paginate(12);

            $activeCategoryName = $this->categories
                ->firstWhere('slug', $this->selectedCategory)
                ->name ?? 'Products';

            return view('livewire.home-page', [
                'products'              => $products,
                'featuredProducts'      => $featuredProducts,
                'allProductsByCategory' => null,
                'activeCategoryName'    => $activeCategoryName,
                'background'            => $this->background,
                'header'                => $this->header,
                'footer'                => $this->footer,
                'marqueeMessages'       => $this->marqueeMessages,
            ]);
        }

        // All categories with their products
        $allProductsByCategory = Category::query()
            ->withoutGlobalScopes()
            ->when($this->shop, fn($q) => $q->where('shop_id', $this->shop->id))
            ->whereHas('products', function ($q) {
                $q->withoutGlobalScopes();
                if (!empty($this->searchTerm)) {
                    $q->where('name', 'LIKE', '%' . $this->searchTerm . '%')
                      ->orWhere('description', 'LIKE', '%' . $this->searchTerm . '%');
                }
                if ($this->shop) {
                    $q->where('shop_id', $this->shop->id);
                }
            })
            ->with(['products' => function ($q) {
                $q->withoutGlobalScopes();
                if (!empty($this->searchTerm)) {
                    $q->where('name', 'LIKE', '%' . $this->searchTerm . '%')
                      ->orWhere('description', 'LIKE', '%' . $this->searchTerm . '%');
                }
                if ($this->shop) {
                    $q->where('shop_id', $this->shop->id);
                }
                $q->with(['media', 'category']);
            }])
            ->get();

        $directProducts = null;
        if ($allProductsByCategory->isEmpty()) {
            $directProducts = (clone $query)->latest('created_at')->paginate(12);
        }

        return view('livewire.home-page', [
            'products'              => $directProducts,
            'featuredProducts'      => $featuredProducts,
            'allProductsByCategory' => $allProductsByCategory->isNotEmpty() ? $allProductsByCategory : null,
            'activeCategoryName'    => 'All Products',
            'background'            => $this->background,
            'header'                => $this->header,
            'footer'                => $this->footer,
            'marqueeMessages'       => $this->marqueeMessages,
        ]);
    }
}


