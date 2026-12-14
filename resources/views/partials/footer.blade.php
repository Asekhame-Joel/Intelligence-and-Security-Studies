<footer
  class="site-footer"
>
  <div
    class="site-container footer-grid"
  >
    <div>
      <svg
        aria-hidden="true"
        class="lucide lucide-shield-check"
        fill="none"
        height="34"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewbox="0 0 24 24"
        width="34"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path
          d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"
        ></path>
        <path d="m9 12 2 2 4-4"></path>
      </svg>
      <h3>
        Intelligence &amp;<br
        />Security Studies
      </h3>
      <p>
        Strategic minds. Ethical leadership.<br
        />A more secure world.
      </p>
      <small
        >Igbinedion University, Okada<br
        />Edo State, Nigeria</small
      >
    </div>
    <div>
      <h4>
        Explore the Department
      </h4>
      <a {!! navlink('about', '') !!}
        >About us</a
      ><a {!! navlink('academics', '') !!}
        >Our programme</a
      ><a {!! navlink('research', '') !!}
        >Research &amp; innovation</a
      >
    </div>
    <div>
      <h4>
        Your Next Chapter
      </h4>
      <a {!! navlink('admissions', '', 'https://iuokada.waeup.org/applicants/ug2026/register') !!}
        >Admissions</a
      ><a {!! navlink('student-experience', '') !!}
        >Student experience</a
      ><a {!! navlink('contact', '') !!}
        >Get in touch</a
      >
    </div>
    <div>
      <h4>
        University Links
      </h4>
      <a
        href="https://iuokada.edu.ng/"
        >University website ↗</a
      ><a
        href="https://cass.iuokada.edu.ng/"
        >Our college ↗</a
      ><a href="https://iuokada.waeup.org/applicants/ug2026/register"
        >Application portal ↗</a
      >
    </div>
  </div>
  <div
    class="site-container footer-bottom"
  >
    <span
      >©
      {{ date('Y') }}
      Intelligence &amp; Security Studies · Igbinedion University,
      Okada</span
    ><button
      aria-label="Back to top"
      class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 hover:bg-accent hover:text-accent-foreground h-9 w-9"
    >
      <svg
        aria-hidden="true"
        class="lucide lucide-arrow-up"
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
        <path d="m5 12 7-7 7 7"></path>
        <path d="M12 19V5"></path>
      </svg>
    </button>
  </div>
</footer>
