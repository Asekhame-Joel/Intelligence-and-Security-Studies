<header
  class="site-header"
>
  <div
    class="site-container brand-row"
  >
    <a {!! navlink('home', 'brand') !!}
      ><span
        class="brand-crest"
        ><img
          alt="Igbinedion University crest"
          height="61"
          src="{{ asset('images/iuo-logo.png') }}"
          width="57" /></span
      ><span
        ><strong
          >IGBINEDION UNIVERSITY, OKADA</strong
        ><small
          >Department of Intelligence &amp; Security Studies</small
        ></span
      ></a
    >
    <div
      class="brand-motto"
    >
      Knowledge. Integrity. Security.<span
        >College of Arts and Social Sciences</span
      >
    </div>
    <button
      aria-label="Open menu"
      class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 hover:bg-accent hover:text-accent-foreground h-9 w-9 mobile-toggle"
    >
      <svg
        aria-hidden="true"
        class="lucide lucide-menu"
        fill="none"
        height="24"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewbox="0 0 24 24"
        width="24"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path d="M4 5h16"></path>
        <path d="M4 12h16"></path>
        <path d="M4 19h16"></path>
      </svg>
    </button>
  </div>
  <div
    class="navigation-row"
  >
    <nav
      aria-label="Main navigation"
      class="site-container"
    >
      <div
        class="navigation-links"
      >
        <div
          class="navigation-item"
        >
          <a {!! navlink('home', 'nav-link') !!}
            >Home</a
          >
        </div>
        <div
          class="navigation-item"
        >
          <a {!! navlink('about', 'nav-link') !!}
            >About<svg
              aria-hidden="true"
              class="lucide lucide-chevron-down"
              fill="none"
              height="12"
              stroke="currentColor"
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              viewbox="0 0 24 24"
              width="12"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path d="m6 9 6 6 6-6"></path></svg
          ></a>
          <div
            class="nav-dropdown"
          >
            <a {!! navlink('about', '') !!}
              >Our department</a
            ><a {!! navlink('research', '') !!}
              >Research &amp; innovation</a
            >
          </div>
        </div>
        <div
          class="navigation-item"
        >
          <a {!! navlink('academics', 'nav-link') !!}
            >Academics<svg
              aria-hidden="true"
              class="lucide lucide-chevron-down"
              fill="none"
              height="12"
              stroke="currentColor"
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              viewbox="0 0 24 24"
              width="12"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path d="m6 9 6 6 6-6"></path></svg
          ></a>
          <div
            class="nav-dropdown"
          >
            <a {!! navlink('academics', '') !!}
              >B.Sc. programme</a
            ><a {!! navlink('admissions', '', 'https://iuokada.waeup.org/applicants/ug2026/register') !!}
              >Admissions</a
            >
          </div>
        </div>
        <div
          class="navigation-item"
        >
          <a {!! navlink('research', 'nav-link') !!}
            >Research</a
          >
        </div>
        <div
          class="navigation-item"
        >
          <a {!! navlink(['student-experience', 'faculty'], 'nav-link') !!}
            >Student Life</a
          >
        </div>
      </div>
      <a {!! navlink('admissions', 'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 bg-primary text-primary-foreground shadow hover:bg-primary/90 h-9 px-4 py-2 nav-apply', 'https://iuokada.waeup.org/applicants/ug2026/register') !!}
        >Apply for Admission
        <svg
          aria-hidden="true"
          class="lucide lucide-arrow-up-right"
          fill="none"
          height="24"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewbox="0 0 24 24"
          width="24"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M7 7h10v10"></path>
          <path d="M7 17 17 7"></path></svg
      ></a>
    </nav>
  </div>
</header>
