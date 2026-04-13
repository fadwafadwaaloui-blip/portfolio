<!-- Portfolio Section -->
<section id="portfolio" class="portfolio section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Portfolio</h2>
    <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
  </div>

  <div class="container">
    <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

      {{-- Filters --}}
      <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
        <li data-filter="*" class="filter-active">All</li>
        @foreach($categories as $category)
          <li data-filter="{{ '.' . $category->slug }}">{{ $category->name }}</li>
        @endforeach
      </ul>

      {{-- Portfolio Items --}}
      <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
        @foreach($products as $product)
          <div class="col-lg-4 col-md-6 portfolio-item isotope-item {{ $product->category->slug ?? '' }}">
            <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid" alt="{{ $product->title }}">
            <div class="portfolio-info">
              <h4>{{ $product->title }}</h4>
              <p>{{ $product->description }}</p>
              <a href="{{ asset('storage/' . $product->image) }}"
                 title="{{ $product->title }}"
                 data-gallery="portfolio-gallery-{{ $product->category->slug ?? 'general' }}"
                 class="glightbox preview-link">
                <i class="bi bi-zoom-in"></i>
              </a>
              <a href="{{ route('portfolio.details', $product->id) ?? '#' }}" title="More Details" class="details-link">
                <i class="bi bi-link-45deg"></i>
              </a>
            </div>
          </div>
        @endforeach
      </div>

    </div>
  </div>

</section>