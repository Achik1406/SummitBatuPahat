@extends('layouts.app')

@section('title')
    Summit Signature Batu Pahat
@endsection

@section('content')

<section class="promoabout">
  <div class="container-abt">
      <h2>Gallery</h2>
      <p class="subtitle">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>

  </div>
</section>


<section class="gallery-photo">
    <div class="tab-labels-wrapper">
    <div class="tab-labels" id="tabLabels">
        <label data-tab="tabone" class="active">Hi Tea</label>
        <label data-tab="tabtwo">Room</label>
        <label data-tab="tabthree">Meeting & Event</label>
        <label data-tab="tabfour">Other</label>
    </div>
    </div>
    <div class="tab-content">
        {{-- Hi Tea Tab --}}
        <div class="tab hi-tea active" data-tab="tabone">
            <div class="container">
                <div class="grid">
                    @foreach ($hiTea as $index => $image)
                        @php
                            $pos = $index % 6;
                            if ($pos < 3) {
                                $colSpan = 'span-4'; // 3 items per row
                            } elseif ($pos < 5) {
                                $colSpan = 'span-6'; // 2 items per row
                            } else {
                                $colSpan = 'span-12'; // full width item
                            }
                        @endphp
                        <div class="item {{ $colSpan }}">
                            <img src="{{ asset($image->filename) }}" alt="Gallery Image">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Room Tab --}}
        <div class="tab room" data-tab="tabtwo">
            <div class="container">
                <div class="grid">
                    @foreach ($room as $index => $image)
                        @php
                            $pos = $index % 6;
                            if ($pos < 3) {
                                $colSpan = 'span-4';
                            } elseif ($pos < 5) {
                                $colSpan = 'span-6';
                            } else {
                                $colSpan = 'span-12';
                            }
                        @endphp
                        <div class="item {{ $colSpan }}">
                            <img src="{{ asset($image->filename) }}" alt="Gallery Image">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Meeting & Event Tab --}}
        <div class="tab meeting" data-tab="tabthree">
            <div class="container">
                <div class="grid">
                    @foreach ($meeting as $index => $image)
                        @php
                            $pos = $index % 6;
                            if ($pos < 3) {
                                $colSpan = 'span-4';
                            } elseif ($pos < 5) {
                                $colSpan = 'span-6';
                            } else {
                                $colSpan = 'span-12';
                            }
                        @endphp
                        <div class="item {{ $colSpan }}">
                            <img src="{{ asset($image->filename) }}" alt="Gallery Image">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Other Tab --}}
        <div class="tab other" data-tab="tabfour">
            <div class="container">
                <div class="grid">
                    @foreach ($other as $index => $image)
                        @php
                            $pos = $index % 6;
                            if ($pos < 3) {
                                $colSpan = 'span-4';
                            } elseif ($pos < 5) {
                                $colSpan = 'span-6';
                            } else {
                                $colSpan = 'span-12';
                            }
                        @endphp
                        <div class="item {{ $colSpan }}">
                            <img src="{{ asset($image->filename) }}" alt="Gallery Image">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function centerActiveTab() {
        const activeLabel = document.querySelector('.tab-labels label.active');
        const wrapper = document.querySelector('.tab-labels-wrapper');

        if (activeLabel && wrapper) {
            const wrapperRect = wrapper.getBoundingClientRect();
            const labelRect = activeLabel.getBoundingClientRect();

            const scrollLeft = wrapper.scrollLeft + (labelRect.left + labelRect.width / 2) - (wrapperRect.left + wrapperRect.width / 2);

            wrapper.scrollTo({
                left: scrollLeft,
                behavior: 'smooth'
            });
        }
    }

    // Update active tab on scroll (ScrollSpy)
    document.addEventListener('DOMContentLoaded', function() {
        const sections = document.querySelectorAll('.tab');
        const labels = document.querySelectorAll('.tab-labels label');

        function onScroll() {
            let currentSection = null;

            sections.forEach(section => {
                const rect = section.getBoundingClientRect();
                if (rect.top <= 100 && rect.bottom >= 100) {
                    currentSection = section.getAttribute('data-tab');
                }
            });

            if (currentSection) {
                labels.forEach(label => {
                    const isActive = label.getAttribute('data-tab') === currentSection;
                    label.classList.toggle('active', isActive);
                });

                centerActiveTab(); // Center the active tab label
            }
        }

        window.addEventListener('scroll', onScroll);

        // Optional: Click to Scroll to Section
        labels.forEach(label => {
            label.addEventListener('click', function() {
                const targetSection = document.querySelector(`.tab[data-tab="${this.getAttribute('data-tab')}"]`);
                if (targetSection) {
                    window.scrollTo({
                        top: targetSection.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
</script>
@endpush


