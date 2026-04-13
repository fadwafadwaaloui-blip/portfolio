<!-- Hero Section -->
<section id="hero" class="hero section">

  @if($hero)
    <img src="{{ asset('storage/' . $hero->image) }}" alt="" data-aos="fade-in">

    <div class="container text-center" data-aos="zoom-out" data-aos-delay="100">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <h2 style="text-shadow: 1px 1px #fff">{{ $hero->title }}</h2>
          <p>{{ $hero->slogan }}</p>
          <a href="{{ $hero->btn_link ?? '#' }}" class="btn-get-started">
            {{ $hero->btn_content }}
          </a>
        </div>
      </div>
    </div>
  @else
    <div class="container text-center">
      <p>No hero content yet. Please add from admin panel.</p>
    </div>
  @endif

</section>