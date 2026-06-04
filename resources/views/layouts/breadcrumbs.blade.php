  @php
      $segments = collect(request()->segments())
          ->filter(fn($seg) => !is_numeric($seg))
          ->values();
      $url = '';
  @endphp

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">

      {{-- <h3 class="mb-0">
        {{ ucwords(str_replace('-', ' ', $segments->last() ?? 'Dashboard')) }}
    </h3> --}}

      <nav aria-label="breadcrumb">
          <ol class="breadcrumb align-items-center mb-0 lh-1">

              <!-- Home -->
              <li class="breadcrumb-item">
                  <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
                      <i class="ri-home-8-line fs-15 text-primary me-1"></i>
                      <span class="text-body fs-14 hover">Dashboard</span>
                  </a>
              </li>

              @foreach ($segments as $index => $segment)
                  @php
                      $url .= '/' . $segment;
                      $name = ucwords(str_replace('-', ' ', $segment));
                  @endphp

                  <li class="breadcrumb-item {{ $index == $segments->count() - 1 ? 'active' : '' }}" aria-current="page">

                      @if ($index != $segments->count() - 1)
                          <a href="{{ url($url) }}" class="text-decoration-none">
                              <span class="text-body fs-14 hover">{{ $name }}</span>
                          </a>
                      @else
                          <span class="text-secondary">{{ $name }}</span>
                      @endif

                  </li>
              @endforeach

          </ol>
      </nav>
  </div>
