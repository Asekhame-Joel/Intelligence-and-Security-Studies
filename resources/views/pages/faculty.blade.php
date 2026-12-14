@extends('layouts.app')

@section('title', 'Faculty & Staff | Intelligence & Security Studies — IUO')

@section('content')
<section
  class="interior-hero"
>
  <div
    class="site-container"
  >
    <div
      class="breadcrumb"
    >
      <a
        href="{{ route('home') }}"
        >Home</a
      ><span
        >/</span
      ><span
        >faculty &amp; staff</span
      >
    </div>
    <span
      class="eyebrow"
      >FACULTY &amp; STAFF</span
    >
    <h1>
      The people behind the purpose.
    </h1>
    <p>
      Discover the academic, administrative, and technical community of
      Intelligence and Security Studies.
    </p>
    <div
      class="hero-rule"
    ></div>
  </div>
</section>
<section
  class="site-container content-section"
>
  <span
    class="eyebrow"
    >OUR COMMUNITY</span
  >
  <h2>
    Faculty &amp; staff directory
  </h2>
  <div
    class="three-columns"
  >
    <article
      class="info-card staff-placeholder"
    >
      <div
        class="staff-avatar"
      >
        <svg
          aria-hidden="true"
          class="lucide lucide-users"
          fill="none"
          height="38"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewbox="0 0 24 24"
          width="38"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
          <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
          <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
          <circle cx="9" cy="7" r="4"></circle>
        </svg>
      </div>
      <h3>
        Academic staff
      </h3>
      <p>
        Official names, photographs, qualifications, and areas of
        specialisation are awaiting confirmation.
      </p>
      <span
        class="status-label"
        >Directory updates forthcoming</span
      >
    </article>
    <article
      class="info-card staff-placeholder"
    >
      <div
        class="staff-avatar"
      >
        <svg
          aria-hidden="true"
          class="lucide lucide-users"
          fill="none"
          height="38"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewbox="0 0 24 24"
          width="38"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
          <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
          <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
          <circle cx="9" cy="7" r="4"></circle>
        </svg>
      </div>
      <h3>
        Administrative staff
      </h3>
      <p>
        Official names, photographs, qualifications, and areas of
        specialisation are awaiting confirmation.
      </p>
      <span
        class="status-label"
        >Directory updates forthcoming</span
      >
    </article>
    <article
      class="info-card staff-placeholder"
    >
      <div
        class="staff-avatar"
      >
        <svg
          aria-hidden="true"
          class="lucide lucide-users"
          fill="none"
          height="38"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewbox="0 0 24 24"
          width="38"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
          <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
          <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
          <circle cx="9" cy="7" r="4"></circle>
        </svg>
      </div>
      <h3>
        Technical staff
      </h3>
      <p>
        Official names, photographs, qualifications, and areas of
        specialisation are awaiting confirmation.
      </p>
      <span
        class="status-label"
        >Directory updates forthcoming</span
      >
    </article>
  </div>
  <p
    class="subtle-note"
  >
    Individual staff profiles will be published when verified
    information is provided.
  </p>
</section>
<section
  class="admissions-band"
>
  <div
    class="site-container"
  >
    <div>
      <span
        class="eyebrow"
        >YOUR FUTURE STARTS HERE</span
      >
      <h2>
        Make a difference. Build a safer world.
      </h2>
      <p>
        Take the next step towards a future in intelligence and
        security.
      </p>
    </div>
    <a
      class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground shadow hover:bg-primary/90 h-9 px-4 py-2 gold-button"
      href="https://iuokada.waeup.org/applicants/ug2026/register"
      >Discover Admissions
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
  </div>
</section>
@endsection
